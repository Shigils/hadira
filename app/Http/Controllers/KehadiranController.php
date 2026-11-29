<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kehadiran;
use App\Models\Pengguna;
use App\Models\PenjadwalanPengguna;
use App\Models\StatusJadwal;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KehadiranController extends Controller
{
    private const PER_HALAMAN = 8;

    public function index(Request $request): View
    {
        $adalahAdmin = $request->user()->adalahAdmin();

        [$data, $ringkasan, $bulan] = $this->susunData($request, $adalahAdmin);

        $tampil = [
            'riwayat' => $this->paginasi($data, $request),
            'ringkasan' => $ringkasan,
            'total' => $data->count(),
            'bulan' => $bulan->format('Y-m'),
            'bulanLabel' => $bulan->translatedFormat('F Y'),
            'periode' => '1 – '.$bulan->copy()->endOfMonth()->translatedFormat('j F Y'),
            'status' => $request->input('status'),
            'bukaFormIzin' => $request->query('aksi') === 'izin' || $request->session()->has('errors'),
        ];

        if (! $adalahAdmin) {
            return view('kehadiran.riwayat', $tampil);
        }

        $tampil['penggunas'] = Pengguna::query()
            ->whereHas('jabatan', fn ($q) => $q->where('nama', 'karyawan'))
            ->orderBy('nama')
            ->get();

        $tampil['penggunaTerpilih'] = $request->integer('pengguna_id') ?: null;

        return view('kehadiran.rekap', $tampil);
    }

    public function unduh(Request $request): StreamedResponse
    {
        $semua = $request->user()->adalahAdmin();
        [$data, , $bulan] = $this->susunData($request, $semua);

        return response()->streamDownload(function () use ($data, $semua): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            $kepala = $semua
                ? ['Tanggal', 'ID Karyawan', 'Karyawan', 'Jam Masuk', 'Jam Pulang', 'Status', 'Keterangan']
                : ['Tanggal', 'Jam Masuk', 'Jam Pulang', 'Status', 'Keterangan'];
            fputcsv($out, $kepala, ',', '"', '\\');

            foreach ($data as $p) {
                $baris = [$p->tanggal->translatedFormat('l, d M Y')];
                if ($semua) {
                    $baris[] = $this->amankanCsv($p->pengguna->kode_karyawan);
                    $baris[] = $this->amankanCsv($p->pengguna->nama);
                }
                array_push(
                    $baris,
                    $p->kehadiran?->waktu_masuk?->format('H:i') ?? '—',
                    $p->kehadiran?->waktu_keluar?->format('H:i') ?? '—',
                    $this->amankanCsv($p->status_tampil),
                    $this->amankanCsv($p->keterangan),
                );
                fputcsv($out, $baris, ',', '"', '\\');
            }

            fclose($out);
        }, 'riwayat-kehadiran-'.$bulan->format('Y-m').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function masuk(Request $request, PenjadwalanPengguna $penjadwalan): RedirectResponse
    {
        abort_unless((int) $penjadwalan->pengguna_id === (int) $request->user()->id, 403);

        $data = $request->validate($this->aturanLokasi());

        $penjadwalan->loadMissing(['status', 'kehadiran', 'jadwal']);

        if (! $penjadwalan->tanggal->isToday()) {
            return back()->withErrors(['absen' => 'Absen hanya dapat dilakukan pada tanggal jadwal hari ini.']);
        }

        if (! str_starts_with($penjadwalan->status->nama, 'Hadir')) {
            return back()->withErrors([
                'absen' => "Status jadwal Anda hari ini \"{$penjadwalan->status->nama}\", sehingga tidak perlu absen.",
            ]);
        }

        if ($penjadwalan->kehadiran !== null) {
            return back()->withErrors(['absen' => 'Anda sudah melakukan absen masuk hari ini.']);
        }

        $lokasi = (! empty($data['latitude']) && ! empty($data['longitude']))
            ? $data['latitude'].','.$data['longitude']
            : (string) config('absensi.lokasi_kantor', 'Kantor Pusat · Jakarta');

        Kehadiran::query()->create([
            'penjadwalan_pengguna_id' => $penjadwalan->id,
            'waktu_masuk' => now(),
            'lokasi_masuk' => $lokasi,
            'catatan' => ! empty($data['catatan']) ? $data['catatan'] : 'Kantor Pusat',
        ]);

        $penjadwalan->load('kehadiran');
        $pesan = 'Absen masuk berhasil dicatat pukul '.now()->format('H:i').' WIB.';
        if ($penjadwalan->terlambat) {
            $pesan .= ' Status tercatat terlambat.';
        }

        return redirect()->route('dashboard')->with('success', $pesan);
    }

    public function keluar(Request $request, Kehadiran $kehadiran): RedirectResponse
    {
        $kehadiran->loadMissing('penjadwalan');

        abort_unless((int) $kehadiran->penjadwalan->pengguna_id === (int) $request->user()->id, 403);

        $data = $request->validate($this->aturanLokasi());

        if ($kehadiran->waktu_keluar !== null) {
            return back()->withErrors(['absen' => 'Anda sudah melakukan absen pulang hari ini.']);
        }

        $lokasi = (! empty($data['latitude']) && ! empty($data['longitude']))
            ? $data['latitude'].','.$data['longitude']
            : (string) config('absensi.lokasi_kantor', 'Kantor Pusat · Jakarta');

        $kehadiran->update([
            'waktu_keluar' => now(),
            'lokasi_keluar' => $lokasi,
            'catatan' => ! empty($data['catatan']) ? $data['catatan'] : $kehadiran->catatan,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Absen pulang berhasil dicatat pukul '.now()->format('H:i').' WIB.');
    }

    public function ajukanIzin(Request $request): RedirectResponse
    {
        $pengguna = $request->user();

        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', Rule::in(['Izin', 'Sakit'])],
            'catatan' => ['required', 'string', 'max:150'],
        ], [
            'tanggal.required' => 'Tanggal pengajuan wajib diisi.',
            'jenis.required' => 'Jenis pengajuan wajib dipilih.',
            'catatan.required' => 'Keterangan pengajuan wajib diisi.',
        ]);

        $tanggal = Carbon::parse($data['tanggal']);

        $jadwalAda = PenjadwalanPengguna::query()
            ->with('kehadiran')
            ->where('pengguna_id', $pengguna->id)
            ->whereDate('tanggal', $tanggal)
            ->first();

        if ($jadwalAda?->kehadiran !== null) {
            return back()
                ->withInput()
                ->withErrors(['tanggal' => 'Sudah ada catatan kehadiran pada tanggal tersebut.']);
        }

        $status = StatusJadwal::query()->firstOrCreate(['nama' => $data['jenis']]);
        $jadwalId = $jadwalAda?->jadwal_id
            ?? Jadwal::query()->orderBy('id')->value('id')
            ?? Jadwal::query()->create([
                'nama' => 'Jam Normal',
                'jam_masuk' => '08:00:00',
                'jam_pulang' => '17:00:00',
            ])->id;

        if ($jadwalAda !== null) {
            $jadwalAda->update([
                'status_id' => $status->id,
                'catatan' => trim($data['catatan']),
            ]);
        } else {
            PenjadwalanPengguna::query()->create([
                'pengguna_id' => $pengguna->id,
                'jadwal_id' => $jadwalId,
                'status_id' => $status->id,
                'tanggal' => $tanggal->toDateString(),
                'catatan' => trim($data['catatan']),
            ]);
        }

        return redirect()
            ->route('kehadiran.index', ['bulan' => $tanggal->format('Y-m')])
            ->with('success', 'Pengajuan '.mb_strtolower($data['jenis']).' berhasil dicatat.');
    }

    /**
     * @return array{0: Collection<int, PenjadwalanPengguna>, 1: array<string, int>, 2: Carbon}
     */
    private function susunData(Request $request, bool $semua): array
    {
        $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
            'status' => ['nullable', 'in:hadir,terlambat,izin,sakit,tanpa-keterangan,terjadwal'],
            'pengguna_id' => ['nullable', 'integer'],
        ]);

        $bulanInput = $request->filled('bulan') ? (string) $request->input('bulan') : now()->format('Y-m');
        $bulan = Carbon::createFromFormat('!Y-m', $bulanInput);

        $semuaData = PenjadwalanPengguna::query()
            ->with(['pengguna.jabatan', 'jadwal', 'status', 'kehadiran'])
            ->whereBetween('tanggal', [
                $bulan->copy()->startOfMonth()->toDateString(),
                $bulan->copy()->endOfMonth()->toDateString(),
            ])
            ->when(
                $semua,
                fn ($q) => $q->when($request->pengguna_id, fn ($w, $id) => $w->where('pengguna_id', $id)),
                fn ($q) => $q->where('pengguna_id', $request->user()->id),
            )
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $hitung = $semuaData->countBy(fn (PenjadwalanPengguna $p): string => Str::slug($p->status_tampil));
        $ringkasan = [
            'hadir' => $hitung->get('hadir', 0),
            'terlambat' => $hitung->get('terlambat', 0),
            'izin' => $hitung->get('izin', 0),
            'sakit' => $hitung->get('sakit', 0),
            'tanpa_keterangan' => $hitung->get('tanpa-keterangan', 0),
        ];

        $filter = $request->input('status');
        $data = $filter
            ? $semuaData->filter(fn (PenjadwalanPengguna $p): bool => Str::slug($p->status_tampil) === $filter)->values()
            : $semuaData;

        return [$data, $ringkasan, $bulan];
    }

    /**
     * @param  Collection<int, PenjadwalanPengguna>  $data
     */
    private function paginasi(Collection $data, Request $request): LengthAwarePaginator
    {
        $halaman = LengthAwarePaginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $data->forPage($halaman, self::PER_HALAMAN)->values(),
            $data->count(),
            self::PER_HALAMAN,
            $halaman,
            ['path' => $request->url(), 'query' => $request->query()],
        );
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function aturanLokasi(): array
    {
        return [
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    private function amankanCsv(string $nilai): string
    {
        if (preg_match('/^[=+@\-\t\r]/', $nilai) === 1) {
            return "'".$nilai;
        }

        return $nilai;
    }
}
