@extends('layouts.app')
@section('title', 'Kelola Karyawan — Hadira')
@section('heading', 'Kelola Karyawan')
@section('subheading', 'Kelola data dan akses seluruh karyawan di satu tempat.')

@php
    $employees = [
        ['Ayu Lestari', 'AL', 'ayu.lestari@circle.id', 'Produk & Desain', 'UI/UX Designer', true, false],
        ['Budi Santoso', 'BS', 'budi.santoso@circle.id', 'Teknologi', 'Frontend Developer', true, true],
        ['Citra Anindya', 'CA', 'citra.anindya@circle.id', 'Human Resources', 'HR Specialist', true, false],
        ['Dimas Pratama', 'DP', 'dimas.pratama@circle.id', 'Pemasaran', 'Content Strategist', true, true],
        ['Nadia Putri', 'NP', 'nadia.putri@circle.id', 'Keuangan', 'Finance Officer', false, false],
        ['Rizky Ramadhan', 'RR', 'rizky.ramadhan@circle.id', 'Teknologi', 'Backend Developer', true, true],
    ];
@endphp

@section('content')
<div class="stats cols-3">
    <article class="card stat"><div class="stat-top">Total karyawan <x-icon name="users" :size="20" class="c-blue" /></div><div class="stat-num">48<small>orang</small></div><div class="stat-bar bg-blue"></div></article>
    <article class="card stat"><div class="stat-top">Karyawan aktif <x-icon name="user-check" :size="20" class="c-green" /></div><div class="stat-num">46<small>orang</small></div><div class="stat-bar bg-green"></div></article>
    <article class="card stat"><div class="stat-top">Karyawan nonaktif <x-icon name="user-minus" :size="20" class="c-gray" /></div><div class="stat-num">2<small>orang</small></div><div class="stat-bar bg-gray"></div></article>
</div>

<section class="card" style="margin-top:28px">
    <div class="card-head">
        <div><h2>Daftar karyawan</h2><p>Pastikan data tim selalu lengkap dan terkini.</p></div>
        <div class="emp-actions">
            <button type="button" class="btn btn-outline btn-sm"><x-icon name="download" :size="18" />Ekspor</button>
            <button type="button" class="btn btn-primary btn-sm"><x-icon name="plus" :size="18" />Tambah karyawan</button>
        </div>
    </div>

    <div class="emp-filter">
        <div class="control search"><x-icon name="search" :size="18" /><input type="text" placeholder="Cari nama atau email karyawan..."></div>
        <div class="control select"><select aria-label="Departemen"><option>Semua departemen</option></select><x-icon name="chevron-down" :size="16" /></div>
        <div class="control select sm"><select aria-label="Status"><option>Semua status</option></select><x-icon name="chevron-down" :size="16" /></div>
    </div>

    <div class="table-wrap">
        <table class="table tall">
            <colgroup><col style="width:30%"><col style="width:18%"><col style="width:18.4%"><col style="width:23.3%"><col style="width:10.3%"></colgroup>
            <thead><tr>
                <th><span style="display:flex;align-items:center;gap:12px"><input class="check" type="checkbox" aria-label="Pilih semua">Karyawan</span></th>
                <th>Departemen</th><th>Jabatan</th><th>Status</th><th>Aksi</th>
            </tr></thead>
            <tbody>
                @foreach ($employees as [$name, $ini, $email, $dept, $job, $active, $tint])
                    <tr>
                        <td><div class="person"><input class="check" type="checkbox" aria-label="Pilih {{ $name }}"><span class="avatar {{ $tint ? 'tint' : '' }}">{{ $ini }}</span><div><strong>{{ $name }}</strong><small>{{ $email }}</small></div></div></td>
                        <td>{{ $dept }}</td>
                        <td>{{ $job }}</td>
                        <td><span class="badge {{ $active ? 'badge-hadir' : 'badge-nonaktif' }}">{{ $active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td><div class="row-actions"><button type="button" class="edit" aria-label="Ubah"><x-icon name="edit" :size="18" /></button><button type="button" class="more" aria-label="Lainnya"><x-icon name="more" :size="18" /></button></div></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="table-foot">
        <span>Menampilkan 1–6 dari 48 data</span>
        <div class="pagination">
            <a href="#" class="arrow" aria-label="Sebelumnya"><x-icon name="chevron-left" :size="16" /></a>
            <span class="current">1</span><a href="#">2</a><span>…</span><a href="#">8</a>
            <a href="#" class="arrow" aria-label="Berikutnya"><x-icon name="chevron-right" :size="16" /></a>
        </div>
    </div>
</section>

<p class="info-plain" style="margin-top:20px"><x-icon name="shield" :size="18" />Data karyawan hanya dapat diakses oleh administrator yang berwenang.</p>
@endsection
