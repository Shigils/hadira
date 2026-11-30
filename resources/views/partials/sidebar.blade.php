@php
    $pengguna = auth()->user();
    $adalahAdmin = $pengguna?->adalahAdmin() ?? false;

    $items = [
        ['dashboard', 'home', 'Beranda', route('dashboard')],
        ...($adalahAdmin
            ? [
                ['pengguna.*', 'users', 'Kelola Karyawan', route('pengguna.index')],
                ['jadwal.*', 'clock', 'Jadwal Kerja', route('jadwal.index')],
                ['penjadwalan.index|penjadwalan.create|penjadwalan.edit', 'calendar', 'Penjadwalan', route('penjadwalan.index')],
            ]
            : [
                ['penjadwalan.saya', 'calendar', 'Jadwal Saya', route('penjadwalan.saya')],
            ]),
        ['kehadiran.*', 'history', 'Riwayat', route('kehadiran.index')],
        ['profil.*', 'user', 'Profil', route('profil.edit')],
    ];
@endphp
<aside class="sidebar">
    <a href="{{ route('dashboard') }}" class="brand">
        <img src="{{ asset('images/logo.svg') }}" alt="Hadira">
        <span class="brand-text"><span class="brand-name">Hadira</span><span class="brand-sub">ATTENDANCE</span></span>
    </a>

    <div class="nav-label">{{ $adalahAdmin ? 'Ruang Admin' : 'Ruang Kerja' }}</div>
    <nav class="nav" aria-label="Navigasi utama">
        @foreach ($items as [$pola, $icon, $label, $url])
            @php
                $aktifMenu = request()->routeIs(explode('|', $pola));
            @endphp
            <a href="{{ $url }}" class="nav-item {{ $aktifMenu ? 'active' : '' }}" @if($aktifMenu) aria-current="page" @endif>
                <x-icon :name="$icon" :size="20" />{{ $label }}
            </a>
        @endforeach
    </nav>

    <details class="help-box popover-wrap">
        <summary>
            <x-icon name="help" :size="22" />
            <h4>Butuh bantuan?</h4>
            <p>Tim HR siap membantu kendala absensi kamu.</p>
            <span style="display:inline-flex;align-items:center;gap:4px;font-size:13px;font-weight:700;color:#fff">Panduan &amp; Kontak HR <x-icon name="chevron-down" :size="14" :stroke="2.2" /></span>
        </summary>
        <div style="margin-top:10px;padding-top:10px;border-top:1px solid #ffffff30;font-size:12px;line-height:1.6;color:#ffffffeb">
            Catat absen masuk saat mulai bekerja dan absen pulang sebelum meninggalkan kantor. Untuk koreksi data, hubungi <strong>hr@hadira.id</strong>.
        </div>
    </details>

    <form action="{{ route('logout') }}" method="POST" class="nav-logout">
        @csrf
        <button type="submit" class="nav-item" style="width:100%;text-align:left">
            <x-icon name="logout" :size="20" />Keluar
        </button>
    </form>
</aside>
