@extends('layouts.app')
@section('title', 'Dashboard — Circle Attendance')
@section('heading', 'Dashboard')
@section('subheading', 'Ringkasan aktivitas absensi kamu hari ini.')

@section('content')
<div class="dash-top">
    <section class="hero">
        <div class="hero-date">Senin, 26 Oktober 2026</div>
        <h2>Selamat pagi, Ayu! ☀️</h2>
        <p>Semangat berkarya hari ini.<br>Kehadiranmu membuat perbedaan.</p>
        <span class="hero-loc"><x-icon name="pin" :size="16" />Kantor Pusat · Jakarta</span>
        <img class="hero-img" src="{{ asset('images/hero-illustration.png') }}" alt="">
    </section>

    <section class="card status-card">
        <div class="card-head"><h2>Status hari ini</h2><span class="badge badge-hadir">Hadir</span></div>
        <div class="status-times">
            <div><small>Jam masuk</small><strong>08:00</strong></div>
            <div><small>Jam pulang</small><strong class="empty">— : —</strong></div>
        </div>
        {{-- TODO backend: aksi absen masuk / pulang --}}
        <button type="button" class="btn btn-primary btn-block"><x-icon name="logout" :size="18" />Absen pulang</button>
        <p class="status-note">Jam kerja hari ini: 08:00 – 17:00 WIB</p>
    </section>
</div>

<div class="section-title"><h2>Ringkasan bulan ini</h2><span>Oktober 2026</span></div>
<div class="stats">
    <article class="card stat"><div class="stat-top">Hadir <x-icon name="cal-check" :size="20" class="c-green" /></div><div class="stat-num">18<small>hari</small></div><div class="stat-bar bg-green"></div></article>
    <article class="card stat"><div class="stat-top">Terlambat <x-icon name="clock" :size="20" class="c-amber" /></div><div class="stat-num">2<small>hari</small></div><div class="stat-bar bg-amber"></div></article>
    <article class="card stat"><div class="stat-top">Izin <x-icon name="file-check" :size="20" class="c-blue" /></div><div class="stat-num">1<small>hari</small></div><div class="stat-bar bg-blue"></div></article>
    <article class="card stat"><div class="stat-top">Sisa cuti <x-icon name="cal-heart" :size="20" class="c-gray" /></div><div class="stat-num">8<small>hari</small></div><div class="stat-bar bg-gray"></div></article>
</div>

<section class="card" style="margin-top:28px">
    <div class="card-head">
        <h2>Absensi terbaru</h2>
        <a href="{{ route(($role ?? 'employee') === 'admin' ? 'hadira.admin.history' : 'hadira.employee.history') }}" class="link-teal">Lihat semua riwayat <x-icon name="arrow-right" :size="14" :stroke="2.2" /></a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <colgroup><col style="width:26.3%"><col style="width:22.2%"><col style="width:24.9%"><col style="width:26.6%"></colgroup>
            <thead><tr><th>Tanggal</th><th>Jam masuk</th><th>Jam pulang</th><th>Status</th></tr></thead>
            <tbody>
                <tr><td>Senin, 26 Okt 2026</td><td>08:00</td><td>—</td><td><span class="badge badge-hadir">Hadir</span></td></tr>
                <tr><td>Jumat, 23 Okt 2026</td><td>07:54</td><td>17:02</td><td><span class="badge badge-hadir">Hadir</span></td></tr>
                <tr><td>Kamis, 22 Okt 2026</td><td>08:18</td><td>17:10</td><td><span class="badge badge-terlambat">Terlambat</span></td></tr>
                <tr><td>Rabu, 21 Okt 2026</td><td>—</td><td>—</td><td><span class="badge badge-izin">Izin</span></td></tr>
            </tbody>
        </table>
    </div>
</section>

<div class="info-bar" style="margin-top:24px">
    <span class="left"><x-icon name="info" :size="18" />Jangan lupa absen pulang sebelum meninggalkan kantor. Selamat bekerja!</span>
    <a href="#">Panduan absensi <x-icon name="arrow-up-right" :size="13" :stroke="2.2" /></a>
</div>
@endsection
