@php
    $pengguna = auth()->user();
    $adalahAdmin = $pengguna?->adalahAdmin() ?? false;

    // [pola rute aktif, ikon, label pendek di rail, label lengkap untuk pembaca layar, url]
    $items = [
        ['dashboard', 'home', 'Beranda', 'Beranda', route('dashboard')],
        ...($adalahAdmin
            ? [
                ['pengguna.*', 'users', 'Karyawan', 'Kelola Karyawan', route('pengguna.index')],
                ['jadwal.*', 'clock', 'Jam Kerja', 'Jadwal Kerja', route('jadwal.index')],
                ['penjadwalan.index|penjadwalan.create|penjadwalan.edit', 'calendar', 'Penjadwalan', 'Penjadwalan', route('penjadwalan.index')],
                ['pengajuan.*', 'file-check', 'Pengajuan', 'Pengajuan Izin', route('pengajuan.index')],
            ]
            : [
                ['penjadwalan.saya', 'calendar', 'Jadwal', 'Jadwal Saya', route('penjadwalan.saya')],
            ]),
        ['kehadiran.*', 'history', 'Riwayat', 'Riwayat', route('kehadiran.index')],
        ['profil.*', 'user', 'Profil', 'Profil', route('profil.edit')],
    ];
@endphp
<aside class="sidebar">
    <a href="{{ route('dashboard') }}" class="brand">
        <x-logo :size="48" />
        <span class="brand-text"><span class="brand-name">Hadira</span><span class="brand-sub">ABSENSI</span></span>
    </a>

    <div class="nav-label">{{ $adalahAdmin ? 'Admin' : 'Kerja' }}</div>
    <nav class="nav" aria-label="Navigasi utama">
        @foreach ($items as [$pola, $icon, $label, $labelLengkap, $url])
            @php
                $aktifMenu = request()->routeIs(explode('|', $pola));
            @endphp
            <a href="{{ $url }}" class="nav-item {{ $aktifMenu ? 'active' : '' }}" @if ($label !== $labelLengkap) aria-label="{{ $labelLengkap }}" title="{{ $labelLengkap }}" @endif @if ($aktifMenu) aria-current="page" @endif>
                {{-- Sorotan matcha dipisah dari teks agar bisa "mengalir" ke menu baru saat pindah halaman --}}
                @if ($aktifMenu)
                    <span class="nav-sorot" aria-hidden="true"></span>
                @endif
                <x-icon :name="$icon" :size="22" />{{ $label }}
            </a>
        @endforeach
    </nav>

    @unless ($adalahAdmin)
        <details class="help-box popover-wrap">
            <summary class="nav-item" aria-label="Butuh bantuan? Panduan dan kontak HR">
                <x-icon name="help" :size="22" />Bantuan
            </summary>
            <div class="popover-panel">
                <h4>Butuh bantuan?</h4>
                <p>Catat absen masuk saat mulai bekerja dan absen pulang sebelum meninggalkan kantor (paling lambat di hari yang sama). Untuk koreksi data, hubungi <strong>hr@hadira.id</strong>.</p>
            </div>
        </details>
    @endunless

    <form action="{{ route('logout') }}" method="POST" class="nav-logout">
        @csrf
        <button type="submit" class="nav-item" style="width:100%">
            <x-icon name="logout" :size="22" />Keluar
        </button>
    </form>
</aside>
