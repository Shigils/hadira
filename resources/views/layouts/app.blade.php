@extends('layouts.base')

@php
    $penggunaAktif = auth()->user();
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
                @hasSection('head_action')
                    @yield('head_action')
                @endif

                <details class="popover-wrap">
                    <summary class="bell" aria-label="Notifikasi">
                        <x-icon name="bell" :size="20" />
                    </summary>
                    <div class="popover-panel">
                        <h4>Notifikasi</h4>
                        <p>Semua catatan kehadiran dan jadwal kerja kamu telah tersinkronisasi di server.</p>
                    </div>
                </details>

                <a href="{{ route('profil.edit') }}" class="user-pill">
                    <span class="avatar">{{ $penggunaAktif->inisial }}</span>
                    <div class="meta">
                        <strong>{{ $penggunaAktif->nama }}</strong>
                        <small>{{ $penggunaAktif->label_posisi }}</small>
                    </div>
                </a>
            </div>
        </header>

        <main class="page-body">
            @include('partials.flash')
            @yield('content')
        </main>

        <footer class="page-foot">
            <span>© {{ now()->year }} Hadira. Semua hak dilindungi.</span>
            <span>Waktu Indonesia Barat (WIB) · {{ now()->format('H:i') }}</span>
        </footer>
    </div>
</div>
@endsection
