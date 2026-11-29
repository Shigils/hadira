<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\PenjadwalanPengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        $pengguna = $request->user();
        $pengguna->loadMissing('jabatan');

        $jadwalAktif = PenjadwalanPengguna::query()
            ->with('jadwal')
            ->where('pengguna_id', $pengguna->id)
            ->orderByDesc('tanggal')
            ->first()?->jadwal
            ?? Jadwal::query()->orderBy('id')->first();

        return view('profil.edit', [
            'pengguna' => $pengguna,
            'jadwalAktif' => $jadwalAktif,
            'lokasiKantor' => config('absensi.lokasi_kantor'),
            'modeSandi' => $request->boolean('ubah_sandi'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $pengguna = $request->user();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:16', 'regex:/^[0-9+\-\s]+$/'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', Rule::in(['Perempuan', 'Laki-laki'])],
            'alamat' => ['nullable', 'string', 'max:255'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'telepon.regex' => 'Format nomor telepon tidak valid.',
        ]);

        $pengguna->update($data);

        return redirect()
            ->route('profil.edit')
            ->with('success', 'Informasi profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($data['password']),
        ]);

        return redirect()
            ->route('profil.edit')
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
