@extends('layouts.app')
@section('title', 'Profil Pengguna — Circle Attendance')
@section('heading', 'Profil Pengguna')
@section('subheading', 'Kelola informasi pribadi dan keamanan akun kamu.')

@section('content')
<div class="profile-grid">
    <div class="stack">
        <section class="card profile-card">
            <span class="avatar lg">AL</span>
            <h2>Ayu Lestari</h2>
            <p class="role">UI/UX Designer</p>
            <p class="idk">ID Karyawan: CIR-024</p>
            <span class="badge badge-hadir">Karyawan aktif</span><br>
            <button type="button" class="btn btn-outline btn-sm"><x-icon name="camera" :size="18" />Ubah foto</button>
            <p class="hint">JPG atau PNG. Maksimal 2 MB.</p>
        </section>

        <section class="card">
            <div class="card-head"><h2 style="font-size:17px">Informasi pekerjaan</h2></div>
            <div class="job-list">
                <div><small>Departemen</small><strong>Produk &amp; Desain</strong></div>
                <div><small>Lokasi kerja</small><strong>Kantor Pusat, Jakarta</strong></div>
                <div><small>Tanggal bergabung</small><strong>12 Januari 2024</strong></div>
                <div><small>Jadwal kerja</small><strong>Senin – Jumat · 08:00 – 17:00</strong></div>
            </div>
        </section>

        <div class="info-bar"><span class="left"><x-icon name="info" :size="18" />Perubahan data pekerjaan dapat diajukan melalui tim HR.</span></div>
    </div>

    <div class="stack">
        {{-- TODO backend: form simpan profil --}}
        <form class="card" action="#" method="post">
            <div class="card-head" style="margin-bottom:16px"><div><h2 style="font-size:17px">Informasi pribadi</h2><p>Pastikan informasi kontak kamu selalu terbaru.</p></div></div>
            <div class="form-grid">
                <div class="field"><label>Nama lengkap</label><div class="control"><input type="text" name="name" value="Ayu Lestari"></div></div>
                <div class="field"><label>ID karyawan</label><div class="control readonly"><input type="text" value="CIR-024" readonly></div></div>
                <div class="field"><label>Email kantor</label><div class="control readonly"><input type="email" value="ayu.lestari@circle.id" readonly></div></div>
                <div class="field"><label>Nomor telepon</label><div class="control"><input type="tel" name="phone" value="0812 3456 7890"></div></div>
                <div class="field"><label>Tanggal lahir</label><div class="control"><x-icon name="calendar" :size="18" /><input type="text" name="birthdate" value="15 Mei 1998"></div></div>
                <div class="field"><label>Jenis kelamin</label><div class="control"><x-icon name="chevron-down" :size="16" /><select name="gender"><option>Perempuan</option><option>Laki-laki</option></select></div></div>
                <div class="field full"><label>Alamat</label><div class="control"><input type="text" name="address" value="Jl. Melati No. 24, Jakarta Selatan"></div></div>
            </div>
            <div class="form-actions">
                <small>Email dan ID dikelola oleh HR.</small>
                <div class="group"><button type="button" class="btn btn-outline btn-sm">Batal</button><button type="submit" class="btn btn-primary btn-sm">Simpan perubahan</button></div>
            </div>
        </form>

        <section class="card">
            <div class="card-head" style="margin-bottom:16px"><h2 style="font-size:17px">Keamanan akun</h2></div>
            <div class="security-row">
                <div class="left"><span class="icon-box"><x-icon name="lock" :size="20" /></span><div><strong>Kata sandi</strong><small>Terakhir diubah 12 September 2026</small></div></div>
                <button type="button" class="btn btn-outline btn-sm">Ubah kata sandi</button>
            </div>
            <p class="security-note">Gunakan kombinasi huruf, angka, dan simbol untuk menjaga keamanan akunmu.</p>
        </section>
    </div>
</div>
@endsection
