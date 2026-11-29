@php
    $admin = ($role ?? 'employee') === 'admin';
    $prefix = $admin ? 'hadira.admin.' : 'hadira.employee.';
    $items = [
        ['home', 'home', 'Beranda', route($prefix . 'home')],
        ...($admin ? [['employees', 'users', 'Kelola Karyawan', route('hadira.admin.employees')]] : []),
        ['history', 'history', 'Riwayat', route($prefix . 'history')],
        ['profile', 'user', 'Profil', route($prefix . 'profile')],
    ];
@endphp
<aside class="sidebar">
    <a href="{{ route($prefix . 'home') }}" class="brand">
        <img src="{{ asset('images/logo.svg') }}" alt="">
        <span class="brand-text"><span class="brand-name">Circle</span><span class="brand-sub">ATTENDANCE</span></span>
    </a>

    <div class="nav-label">{{ $admin ? 'Ruang Admin' : 'Ruang Kerja' }}</div>
    <nav class="nav" aria-label="Navigasi utama">
        @foreach ($items as [$key, $icon, $label, $url])
            <a href="{{ $url }}" class="nav-item {{ ($active ?? '') === $key ? 'active' : '' }}" @if(($active ?? '') === $key) aria-current="page" @endif>
                <x-icon :name="$icon" :size="20" />{{ $label }}
            </a>
        @endforeach
    </nav>

    <div class="help-box">
        <x-icon name="help" :size="22" />
        <h4>Butuh bantuan?</h4>
        <p>Tim HR siap membantu kendala absensi kamu.</p>
        <a href="#">Hubungi HR <x-icon name="arrow-up-right" :size="13" :stroke="2.2" /></a>
    </div>
    <a href="{{ route('hadira.login') }}" class="nav-item nav-logout"><x-icon name="logout" :size="20" />Keluar</a>
</aside>
