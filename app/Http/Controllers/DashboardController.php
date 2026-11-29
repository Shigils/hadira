<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Pengguna;
use App\Models\PenjadwalanPengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $pengguna = $request->user();
        $pengguna->loadMissing('jabatan');

        if ($pengguna->adalahAdmin()) {
            return $this->untukAdmin($pengguna);
        }

        return $this->untukKaryawan($pengguna);
    }

    private function untukKaryawan(Pengguna $pengguna): View
    {
        $milikSaya = fn () => PenjadwalanPengguna::query()
            ->with(['jadwal', 'status', 'kehadiran'])
            ->where('pengguna_id', $pengguna->id);

        $hariIni = $milikSaya()->whereDate('tanggal', today())->first();

        $aksi = 'tidak_ada';
        if ($hariIni !== null) {
            if (! str_starts_with($hariIni->status->nama, 'Hadir')) {
                $aksi = 'libur';
            } elseif ($hariIni->kehadiran === null) {
                $aksi = 'masuk';
            } elseif ($hariIni->kehadiran->waktu_keluar === null) {
                $aksi = 'keluar';
            } else {
                $aksi = 'selesai';
            }
        }

        $bulanIni = $milikSaya()
            ->whereBetween('tanggal', [
                today()->startOfMonth()->toDateString(),
                today()->endOfMonth()->toDateString(),
            ])
            ->get();

        $hitung = $bulanIni->countBy(fn (PenjadwalanPengguna $p): string => Str::slug($p->status_tampil));

        $izinTahunIni = PenjadwalanPengguna::query()
            ->where('pengguna_id', $pengguna->id)
            ->whereYear('tanggal', today()->year)
            ->whereHas('status', fn ($q) => $q->where('nama', 'Izin'))
            ->count();

        $ringkasan = [
            'hadir' => $hitung->get('hadir', 0),
            'terlambat' => $hitung->get('terlambat', 0),
            'izin' => $hitung->get('izin', 0),
            'sisa_cuti' => max(0, (int) config('absensi.jatah_cuti', 12) - $izinTahunIni),
        ];

        $terbaru = $milikSaya()
            ->whereDate('tanggal', '<=', today())
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard.karyawan', [
            'salam' => $this->salamWaktu(),
            'namaDepan' => Str::of($pengguna->nama)->trim()->explode(' ')->first(),
            'tanggal' => now()->translatedFormat('l, d F Y'),
            'bulanLabel' => now()->translatedFormat('F Y'),
            'jamSekarang' => now()->format('H:i'),
            'lokasiKantor' => config('absensi.lokasi_kantor'),
            'hariIni' => $hariIni,
            'aksi' => $aksi,
            'ringkasan' => $ringkasan,
            'terbaru' => $terbaru,
        ]);
    }

    private function untukAdmin(Pengguna $pengguna): View
    {
        $totalKaryawan = Pengguna::query()
            ->whereHas('jabatan', fn ($q) => $q->where('nama', 'karyawan'))
            ->count();

        $karyawanAktif = Pengguna::query()
            ->where('aktif', true)
            ->whereHas('jabatan', fn ($q) => $q->where('nama', 'karyawan'))
            ->count();

        $kueriHariIni = PenjadwalanPengguna::query()->whereDate('tanggal', today());

        $ringkasan = [
            'total_karyawan' => $totalKaryawan,
            'karyawan_aktif' => $karyawanAktif,
            'sudah_absen' => (clone $kueriHariIni)->has('kehadiran')->count(),
            'belum_absen' => (clone $kueriHariIni)
                ->doesntHave('kehadiran')
                ->whereHas('status', fn ($q) => $q->where('nama', 'like', 'Hadir%'))
                ->count(),
            'izin_sakit' => (clone $kueriHariIni)
                ->whereHas('status', fn ($q) => $q->whereIn('nama', ['Izin', 'Sakit']))
                ->count(),
        ];

        $mulaiGrafik = today()->subDays(6);
        $dataMingguan = PenjadwalanPengguna::query()
            ->whereBetween('tanggal', [$mulaiGrafik->toDateString(), today()->toDateString()])
            ->has('kehadiran')
            ->get()
            ->countBy(fn (PenjadwalanPengguna $p): string => $p->tanggal->toDateString());

        $pembagi = max(1, $karyawanAktif);
        $grafikMingguan = [];
        for ($i = 6; $i >= 0; $i--) {
            $hari = today()->subDays($i);
            $jumlah = (int) $dataMingguan->get($hari->toDateString(), 0);
            $grafikMingguan[] = [
                'label' => $hari->translatedFormat('D'),
                'tanggal' => $hari->translatedFormat('d M'),
                'jumlah' => $jumlah,
                'tinggi' => max(6, (int) round(($jumlah / $pembagi) * 96)),
                'hari_ini' => $i === 0,
            ];
        }

        $jadwalHariIni = PenjadwalanPengguna::query()
            ->with(['pengguna.jabatan', 'jadwal', 'status', 'kehadiran'])
            ->whereDate('tanggal', today())
            ->orderByDesc(
                Kehadiran::query()
                    ->select('waktu_masuk')
                    ->whereColumn('penjadwalan_pengguna_id', 'penjadwalan_penggunas.id')
                    ->limit(1)
            )
            ->orderBy('id')
            ->limit(10)
            ->get();

        $aktivitasTerbaru = Kehadiran::query()
            ->with(['penjadwalan.pengguna'])
            ->latest('updated_at')
            ->limit(4)
            ->get();

        return view('dashboard.admin', [
            'salam' => $this->salamWaktu(),
            'namaDepan' => Str::of($pengguna->nama)->trim()->explode(' ')->first(),
            'tanggal' => now()->translatedFormat('l, d F Y'),
            'ringkasan' => $ringkasan,
            'grafikMingguan' => $grafikMingguan,
            'jadwalHariIni' => $jadwalHariIni,
            'aktivitasTerbaru' => $aktivitasTerbaru,
        ]);
    }

    private function salamWaktu(): string
    {
        $jam = now()->hour;

        return match (true) {
            $jam < 11 => 'pagi',
            $jam < 15 => 'siang',
            $jam < 18 => 'sore',
            default => 'malam',
        };
    }
}
