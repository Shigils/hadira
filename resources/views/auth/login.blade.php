@extends('layouts.base')
@section('title', 'Masuk — Hadira')

@php
    $peranAktif = old('peran', $peran ?? 'karyawan');
    $emailDefault = $peranAktif === 'admin' ? 'admin@hadira.id' : 'ayu.lestari@hadira.id';
    $tampilSandi = $lihatSandi ?? false;
@endphp

@section('body')
<div class="login">
    <section class="login-hero">
        <div class="brand">
            <img src="{{ asset('images/logo.svg') }}" alt="Hadira">
            <span class="brand-text"><span class="brand-name">Hadira</span><span class="brand-sub">ATTENDANCE</span></span>
        </div>

        <div class="eyebrow">Hadir untuk hari yang lebih baik</div>
        <h1>Absensi lebih mudah,<br>kerja lebih produktif.</h1>
        <p class="lead">Mulai hari dengan satu langkah sederhana. Catat kehadiran, pantau aktivitas, dan fokus pada hal yang berarti.</p>

        {{-- Ilustrasi + badge dibungkus supaya ukurannya ikut tinggi layar dan tidak menutupi teks --}}
        <div class="login-art">
            <img class="login-illu" src="{{ asset('images/login-illustration.png') }}" alt="">
            <div class="login-badge">
                <span class="tick"><x-icon name="check" :size="17" :stroke="2.4" /></span>
                <div><strong>Hadir tepat waktu!</strong><small>Langkah kecil, dampak besar.</small></div>
            </div>
        </div>
        <p class="login-slogan">Hadir hari ini. Langkah hebat esok hari.</p>
    </section>

    <section class="login-main">
        <p class="login-help">
            Ada kendala?
            <a href="{{ route('login', ['peran' => $peranAktif, 'bantuan' => 'hr']) }}">Hubungi HR</a>
        </p>

        {{-- Logo untuk layar kecil (panel kiri disembunyikan di bawah 1200px) --}}
        <div class="brand login-mobile-brand">
            <img src="{{ asset('images/logo.svg') }}" alt="Hadira">
            <span class="brand-text"><span class="brand-name">Hadira</span><span class="brand-sub">ATTENDANCE</span></span>
        </div>

        <form class="login-form" action="{{ route('login.store') }}" method="POST">
            @csrf
            <input type="hidden" name="peran" value="{{ $peranAktif }}">

            <h1>Selamat datang kembali</h1>
            <p class="sub">Masuk untuk mulai absen hari ini.</p>

            @if (($bantuan ?? null) === 'hr')
                <div class="alert alert-info" style="margin-top:18px" role="status">
                    <x-icon name="info" :size="18" />
                    <div>Hubungi tim HR di <strong>hr@hadira.id</strong> jika mengalami kendala akses akun.</div>
                </div>
            @elseif (($bantuan ?? null) === 'sandi')
                <div class="alert alert-info" style="margin-top:18px" role="status">
                    <x-icon name="help" :size="18" />
                    <div>Untuk reset kata sandi akun kantor, hubungi HR. Akun demo memakai sandi <strong>password123</strong>.</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" style="margin-top:18px" role="alert">
                    <x-icon name="alert" :size="18" />
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <div class="role-tabs" role="tablist" aria-label="Pilih peran masuk">
                <a href="{{ route('login', ['peran' => 'karyawan']) }}" class="{{ $peranAktif === 'karyawan' ? 'active' : '' }}" role="tab" aria-selected="{{ $peranAktif === 'karyawan' ? 'true' : 'false' }}">
                    <x-icon name="user" :size="18" />Karyawan
                </a>
                <a href="{{ route('login', ['peran' => 'admin']) }}" class="{{ $peranAktif === 'admin' ? 'active' : '' }}" role="tab" aria-selected="{{ $peranAktif === 'admin' ? 'true' : 'false' }}">
                    <x-icon name="shield" :size="18" />Admin
                </a>
            </div>

            <div class="field">
                <label for="email">Email kantor</label>
                <div class="control">
                    <x-icon name="mail" :size="18" />
                    <input id="email" name="email" type="email" value="{{ old('email', $emailDefault) }}" autocomplete="email" required>
                </div>
            </div>

            <div class="field">
                <label for="password">Kata sandi</label>
                <div class="control">
                    <x-icon name="lock" :size="18" />
                    <input id="password" name="password" type="{{ $tampilSandi ? 'text' : 'password' }}" value="password123" autocomplete="current-password" required>
                    <a href="{{ route('login', ['peran' => $peranAktif, 'lihat_sandi' => $tampilSandi ? 0 : 1]) }}" class="toggle-eye" aria-label="{{ $tampilSandi ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi' }}">
                        <x-icon :name="$tampilSandi ? 'eye' : 'eye-off'" :size="18" />
                    </a>
                </div>
            </div>

            <div class="login-row">
                <label><input class="check" type="checkbox" name="ingat" value="1" @checked(old('ingat', true))> Ingat saya</label>
                <a href="{{ route('login', ['peran' => $peranAktif, 'bantuan' => 'sandi']) }}">Lupa kata sandi?</a>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <x-icon name="arrow-right" :size="18" />Masuk sebagai {{ $peranAktif === 'admin' ? 'Admin' : 'Karyawan' }}
            </button>

            @if ($peranAktif === 'karyawan')
                <a href="{{ route('login', ['peran' => 'admin']) }}" class="admin-link">
                    <x-icon name="shield" :size="16" />Masuk sebagai Admin
                </a>
            @else
                <a href="{{ route('login', ['peran' => 'karyawan']) }}" class="admin-link">
                    <x-icon name="user" :size="16" />Masuk sebagai Karyawan
                </a>
            @endif

            <p class="login-note">
                Akun contoh — Karyawan: <strong>ayu.lestari@hadira.id</strong> · Admin: <strong>admin@hadira.id</strong> · Sandi: <strong>password123</strong>
            </p>
        </form>

        <p class="login-copy">© {{ now()->year }} Hadira · Kebijakan Privasi</p>
    </section>
</div>
@endsection
