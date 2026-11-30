<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $penggunas = $this->kueriFilter($request)
            ->orderBy('nama')
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        $statistik = [
            'total' => Pengguna::query()->count(),
            'aktif' => Pengguna::query()->where('aktif', true)->count(),
            'nonaktif' => Pengguna::query()->where('aktif', false)->count(),
        ];

        $departemens = Pengguna::query()
            ->whereNotNull('departemen')
            ->where('departemen', '!=', '')
            ->distinct()
            ->orderBy('departemen')
            ->pluck('departemen');

        $jabatans = Jabatan::query()->orderBy('id')->get();

        $konfirmasiHapus = $request->filled('hapus')
            ? Pengguna::query()->with('jabatan')->find($request->integer('hapus'))
            : null;

        return view('pengguna.index', compact(
            'penggunas',
            'statistik',
            'departemens',
            'jabatans',
            'konfirmasiHapus',
        ));
    }

    public function show(Pengguna $pengguna): View
    {
        $pengguna->load('jabatan')->loadCount('penjadwalan');

        $riwayatTerbaru = $pengguna->penjadwalan()
            ->with(['jadwal', 'status', 'kehadiran'])
            ->whereDate('tanggal', '<=', today())
            ->orderByDesc('tanggal')
            ->limit(5)
            ->get();

        return view('pengguna.show', compact('pengguna', 'riwayatTerbaru'));
    }

    public function create(): View
    {
        $jabatans = Jabatan::query()->orderBy('id')->get();
        $departemens = $this->daftarDepartemen();

        return view('pengguna.create', compact('jabatans', 'departemens'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan());

        $data['password'] = Hash::make($data['password']);
        $data['aktif'] = $request->boolean('aktif', true);

        Pengguna::query()->create($data);

        return redirect()->route('pengguna.index')
            ->with('success', 'Karyawan baru berhasil ditambahkan.');
    }

    public function edit(Pengguna $pengguna): View
    {
        $pengguna->load('jabatan');
        $jabatans = Jabatan::query()->orderBy('id')->get();
        $departemens = $this->daftarDepartemen();

        return view('pengguna.edit', compact('pengguna', 'jabatans', 'departemens'));
    }

    public function update(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $data = $request->validate($this->aturan($pengguna));

        if ($pengguna->is($request->user())
            && ((int) $data['jabatan_id'] !== (int) $pengguna->jabatan_id || ! $request->boolean('aktif'))) {
            return back()->withInput()->withErrors([
                'jabatan_id' => 'Anda tidak dapat mengubah peran atau menonaktifkan akun Anda sendiri.',
            ]);
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['aktif'] = $request->boolean('aktif');

        $pengguna->update($data);

        return redirect()->route('pengguna.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Request $request, Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->is($request->user())) {
            return back()->withErrors(['pengguna' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        if ($pengguna->penjadwalan()->exists()) {
            return back()->withErrors([
                'pengguna' => 'Karyawan sudah memiliki riwayat jadwal/kehadiran. Nonaktifkan akunnya agar riwayat tetap terjaga.',
            ]);
        }

        $pengguna->delete();

        return redirect()->route('pengguna.index')
            ->with('success', 'Data karyawan berhasil dihapus.');
    }

    public function ekspor(Request $request): StreamedResponse
    {
        $daftar = $this->kueriFilter($request)
            ->orderBy('nama')
            ->orderBy('id')
            ->get();

        return response()->streamDownload(function () use ($daftar): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['ID Karyawan', 'Nama', 'Email', 'Telepon', 'Departemen', 'Jabatan', 'Peran', 'Status'], ',', '"', '\\');

            foreach ($daftar as $p) {
                fputcsv($out, [
                    $p->kode_karyawan,
                    $this->amankanCsv($p->nama),
                    $this->amankanCsv($p->email),
                    $this->amankanCsv($p->telepon),
                    $this->amankanCsv($p->label_departemen),
                    $this->amankanCsv($p->label_posisi),
                    ucfirst($p->jabatan->nama),
                    $p->aktif ? 'Aktif' : 'Nonaktif',
                ], ',', '"', '\\');
            }

            fclose($out);
        }, 'hadira-karyawan.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return Builder<Pengguna>
     */
    private function kueriFilter(Request $request): Builder
    {
        return Pengguna::query()
            ->with('jabatan')
            ->when($request->q, fn (Builder $query, string $cari): Builder => $query->where(
                fn (Builder $w): Builder => $w
                    ->where('nama', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%")
            ))
            ->when($request->departemen, fn (Builder $query, string $dept): Builder => $query->where('departemen', $dept))
            ->when($request->jabatan_id, fn (Builder $query, mixed $id): Builder => $query->where('jabatan_id', $id))
            ->when($request->filled('aktif') && $request->input('aktif') !== '', fn (Builder $query): Builder => $query->where('aktif', $request->boolean('aktif')));
    }

    /**
     * @return array<int, string>
     */
    private function daftarDepartemen(): array
    {
        $bawaan = ['Produk & Desain', 'Teknologi', 'Sumber Daya Manusia', 'Pemasaran', 'Keuangan', 'Operasional'];
        $tersimpan = Pengguna::query()
            ->whereNotNull('departemen')
            ->where('departemen', '!=', '')
            ->distinct()
            ->pluck('departemen')
            ->all();

        return array_values(array_unique([...$bawaan, ...$tersimpan]));
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function aturan(?Pengguna $pengguna = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('penggunas', 'email')->ignore($pengguna?->id)],
            'telepon' => ['required', 'string', 'max:16', 'regex:/^[0-9+\-\s]+$/'],
            'departemen' => ['nullable', 'string', 'max:80'],
            'posisi' => ['nullable', 'string', 'max:80'],
            'password' => $pengguna !== null
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],
            'jabatan_id' => ['required', 'exists:jabatans,id'],
            'aktif' => ['nullable', 'boolean'],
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
