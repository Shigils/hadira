@extends('layouts.base')

@php
    // Data pengguna sementara. Backend tinggal mengirim $user dari controller.
    $admin = ($role ?? 'employee') === 'admin';
    $user = $user ?? [
        'name' => 'Ayu Lestari',
        'initials' => 'AL',
        'position' => $admin ? 'Administrator' : 'UI/UX Designer',
    ];
@endphp

@section('body')
<div class="app">
    @include('partials.sidebar')

    <div class="main">
        <header class="page-head">
            <div>
                <h1>@yield('heading')</h1>
                <p>@yield('subheading')</p>
            </div>
            <div class="head-actions">
                <button class="bell" type="button" aria-label="Notifikasi"><x-icon name="bell" :size="20" /></button>
                <div class="user-pill">
                    <span class="avatar">{{ $user['initials'] }}</span>
                    <div class="meta"><strong>{{ $user['name'] }}</strong><small>{{ $user['position'] }}</small></div>
                    <x-icon name="chevron-down" :size="16" />
                </div>
            </div>
        </header>

        <main class="page-body">
            @yield('content')
        </main>

        <footer class="page-foot">
            <span>© 2026 Hadira. Semua hak dilindungi.</span>
            <span>Waktu Indonesia Barat (WIB)</span>
        </footer>
    </div>
</div>
@endsection
