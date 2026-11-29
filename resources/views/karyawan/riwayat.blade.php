@extends('layouts.app')
@section('title', 'Riwayat Absensi — Circle Attendance')
@section('heading', 'Riwayat Absensi')
@section('subheading', 'Lihat dan pantau catatan kehadiran kamu dengan mudah.')

@php
    $rows = [
        ['Senin, 26 Okt 2026', '08:00', '—', 'hadir', 'Hadir', 'Kantor'],
        ['Jumat, 23 Okt 2026', '07:54', '17:02', 'hadir', 'Hadir', 'Kantor'],
        ['Kamis, 22 Okt 2026', '08:18', '17:10', 'terlambat', 'Terlambat', 'Kantor'],
        ['Rabu, 21 Okt 2026', '—', '—', 'izin', 'Izin', 'Keperluan keluarga'],
        ['Selasa, 20 Okt 2026', '07:58', '17:05', 'hadir', 'Hadir', 'Kantor'],
        ['Senin, 19 Okt 2026', '07:50', '17:00', 'hadir', 'Hadir', 'Kantor'],
        ['Jumat, 16 Okt 2026', '07:56', '17:03', 'hadir', 'Hadir', 'Kantor'],
        ['Kamis, 15 Okt 2026', '08:12', '17:08', 'terlambat', 'Terlambat', 'Kantor'],
    ];
@endphp

@section('content')
<div class="stats">
    <article class="card stat"><div class="stat-top">Hadir <x-icon name="cal-check" :size="20" class="c-green" /></div><div class="stat-num">18<small>hari</small></div><div class="stat-bar bg-green"></div></article>
    <article class="card stat"><div class="stat-top">Terlambat <x-icon name="clock" :size="20" class="c-amber" /></div><div class="stat-num">2<small>hari</small></div><div class="stat-bar bg-amber"></div></article>
    <article class="card stat"><div class="stat-top">Izin <x-icon name="file-check" :size="20" class="c-blue" /></div><div class="stat-num">1<small>hari</small></div><div class="stat-bar bg-blue"></div></article>
    <article class="card stat"><div class="stat-top">Tanpa keterangan <x-icon name="cal-x" :size="20" class="c-gray" /></div><div class="stat-num">0<small>hari</small></div><div class="stat-bar bg-gray"></div></article>
</div>

<section class="card" style="margin-top:28px">
    <div class="card-head">
        <div><h2>Catatan kehadiran</h2><p>Periode 1 – 31 Oktober 2026</p></div>
        <button type="button" class="btn btn-outline btn-sm"><x-icon name="download" :size="18" />Unduh laporan</button>
    </div>

    <div class="filter-row">
        <div class="control sm"><input type="text" value="Oktober 2026" aria-label="Bulan"><x-icon name="calendar" :size="18" /></div>
        <div class="control sm select"><select aria-label="Status"><option>Semua status</option><option>Hadir</option><option>Terlambat</option><option>Izin</option></select><x-icon name="chevron-down" :size="16" /></div>
        <button type="button" class="btn btn-teal" style="padding:0 18px">Terapkan</button>
        <span class="count">22 catatan kehadiran</span>
    </div>

    <div class="table-wrap">
        <table class="table row54">
            <colgroup><col style="width:23.5%"><col style="width:18.4%"><col style="width:18.3%"><col style="width:18.4%"><col style="width:21.4%"></colgroup>
            <thead><tr><th>Tanggal</th><th>Jam masuk</th><th>Jam pulang</th><th>Status</th><th>Keterangan</th></tr></thead>
            <tbody>
                @foreach ($rows as [$date, $in, $out, $cls, $label, $note])
                    <tr><td>{{ $date }}</td><td>{{ $in }}</td><td>{{ $out }}</td><td><span class="badge badge-{{ $cls }}">{{ $label }}</span></td><td>{{ $note }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="table-foot">
        <span>Menampilkan 1–8 dari 22 data</span>
        <div class="pagination">
            <a href="#" class="arrow" aria-label="Sebelumnya"><x-icon name="chevron-left" :size="16" /></a>
            <span class="current">1</span><a href="#">2</a><a href="#">3</a>
            <a href="#" class="arrow" aria-label="Berikutnya"><x-icon name="chevron-right" :size="16" /></a>
        </div>
    </div>
</section>

<div class="info-bar" style="margin-top:24px">
    <span class="left"><x-icon name="help" :size="18" />Ada data yang kurang sesuai? Ajukan koreksi absensi kepada tim HR.</span>
    <a href="#">Hubungi HR <x-icon name="arrow-right" :size="14" :stroke="2.2" /></a>
</div>
@endsection
