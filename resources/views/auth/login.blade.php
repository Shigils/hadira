@extends('layouts.base')
@section('title', 'Masuk — Hadira')

@section('body')
<div class="login">
    <section class="login-hero">
        <div class="brand">
            <img src="{{ asset('images/logo.svg') }}" alt="">
            <span class="brand-text"><span class="brand-name">Circle</span><span class="brand-sub">ATTENDANCE</span></span>
        </div>

        <div class="eyebrow">Hadir untuk hari yang lebih baik</div>
        <h1>Absensi lebih mudah, kerja lebih produktif.</h1>
        <p class="lead">Mulai hari dengan satu langkah sederhana. Catat kehadiran, pantau aktivitas, dan fokus pada hal yang berarti.</p>

        <img class="login-illu" src="{{ asset('images/login-illustration.png') }}" alt="">
        <div class="login-badge">
            <span class="tick"><x-icon name="check" :size="17" :stroke="2.4" /></span>
            <div><strong>Hadir tepat waktu!</strong><small>Langkah kecil, dampak besar.</small></div>
        </div>
        <p class="login-slogan">Satu circle. Banyak langkah hebat.</p>
    </section>

    <section class="login-main">
        <p class="login-help">Ada kendala? <a href="#">Hubungi HR</a></p>

        {{-- TODO backend: arahkan action ke route login + @csrf --}}
        <form class="login-form" action="#" method="post">
            <h1>Selamat datang kembali</h1>
            <p class="sub">Masuk untuk mulai absen hari ini.</p>

            <div class="role-tabs" role="tablist">
                <button type="button" class="active" role="tab"><x-icon name="user" :size="18" />Karyawan</button>
                <button type="button" role="tab"><x-icon name="shield" :size="18" />Admin</button>
            </div>

            <div class="field">
                <label for="email">Email kantor</label>
                <div class="control"><x-icon name="mail" :size="18" /><input id="email" name="email" type="email" value="ayu.lestari@circle.id" autocomplete="email"></div>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <div class="control"><x-icon name="lock" :size="18" /><input id="password" name="password" type="password" value="password123" autocomplete="current-password"><button type="button" class="toggle-eye" aria-label="Tampilkan kata sandi"><x-icon name="eye-off" :size="18" /></button></div>
            </div>

            <div class="login-row">
                <label><input class="check" type="checkbox" name="remember" checked> Ingat saya</label>
                <a href="#">Lupa kata sandi?</a>
            </div>

            <button type="submit" class="btn btn-primary btn-block"><x-icon name="arrow-right" :size="18" />Masuk</button>
            <a href="#" class="admin-link"><x-icon name="shield" :size="16" />Masuk sebagai Admin</a>
            <p class="login-note">Belum punya akun? Hubungi HR untuk mendapatkan akses Hadira perusahaanmu.</p>
        </form>

        <p class="login-copy">© 2026 Hadira · Kebijakan Privasi</p>
    </section>
</div>
@endsection
