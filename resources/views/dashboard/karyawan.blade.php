@extends('layouts.app')
@section('title', 'Dashboard — Hadira')
@section('heading', 'Dashboard')
@section('subheading', 'Ringkasan aktivitas absensi kamu hari ini.')

@section('content')
<div class="dash-top">
    <section class="hero">
        <div class="hero-date">{{ $tanggal }}</div>
        <h2>Selamat {{ $salam }}, {{ $namaDepan }}! ☀️</h2>
        <p>Semangat berkarya hari ini.<br>Kehadiranmu membuat perbedaan.</p>
        <span class="hero-loc"><x-icon name="pin" :size="16" />{{ $lokasiKantor }}</span>
        <img class="hero-img" src="{{ asset('images/hero-illustration.png') }}" alt="">
    </section>

    <section class="card status-card">
        <div class="card-head">
            <h2>Status hari ini</h2>
            @if ($hariIni)
                <span class="badge {{ $hariIni->kelas_badge }}">{{ $hariIni->status_tampil }}</span>
            @else
                <span class="badge badge-nonaktif">Belum terjadwal</span>
            @endif
        </div>

        <div class="status-times">
            <div>
                <small>Jam masuk</small>
                @if ($hariIni?->kehadiran?->waktu_masuk)
                    <strong>{{ $hariIni->kehadiran->waktu_masuk->format('H:i') }}</strong>
                @else
                    <strong class="empty">— : —</strong>
                @endif
            </div>
            <div>
                <small>Jam pulang</small>
                @if ($hariIni?->kehadiran?->waktu_keluar)
                    <strong>{{ $hariIni->kehadiran->waktu_keluar->format('H:i') }}</strong>
                @else
                    <strong class="empty">— : —</strong>
                @endif
            </div>
        </div>

        @if ($aksi === 'masuk' && $hariIni)
            <form action="{{ route('kehadiran.masuk', $hariIni) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary btn-block">
                    <x-icon name="login" :size="18" />Absen masuk ({{ $jamSekarang }} WIB)
                </button>
            </form>
        @elseif ($aksi === 'keluar' && $hariIni?->kehadiran)
            <form action="{{ route('kehadiran.keluar', $hariIni->kehadiran) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-primary btn-block">
                    <x-icon name="logout" :size="18" />Absen pulang ({{ $jamSekarang }} WIB)
                </button>
            </form>
        @elseif ($aksi === 'selesai')
            <button type="button" class="btn btn-teal btn-block" disabled>
                <x-icon name="check" :size="18" />Absensi hari ini selesai
            </button>
        @elseif ($aksi === 'libur' && $hariIni)
            <button type="button" class="btn btn-outline btn-block" disabled>
                <x-icon name="file-check" :size="18" />Tercatat {{ $hariIni->status->nama }}
            </button>
        @else
            <button type="button" class="btn btn-outline btn-block" disabled>
                <x-icon name="calendar" :size="18" />Tidak ada jadwal kerja hari ini
            </button>
        @endif

        <p class="status-note">
            @if ($hariIni?->jadwal)
                Jadwal hari ini ({{ $hariIni->jadwal->nama }}): {{ $hariIni->jadwal->rentang_jam }} WIB
            @else
                Jam kerja standar: {{ config('absensi.jam_kerja_default') }}
            @endif
        </p>
    </section>
</div>

<div class="section-title">
    <h2>Ringkasan bulan ini</h2>
    <span>{{ $bulanLabel }}</span>
</div>
<div class="stats">
    <article class="card stat">
        <div class="stat-top">Hadir <x-icon name="cal-check" :size="20" class="c-green" /></div>
        <div class="stat-num">{{ $ringkasan['hadir'] }}<small>hari</small></div>
        <div class="stat-bar bg-green"></div>
    </article>
    <article class="card stat">
        <div class="stat-top">Terlambat <x-icon name="clock" :size="20" class="c-amber" /></div>
        <div class="stat-num">{{ $ringkasan['terlambat'] }}<small>hari</small></div>
        <div class="stat-bar bg-amber"></div>
    </article>
    <article class="card stat">
        <div class="stat-top">Izin <x-icon name="file-check" :size="20" class="c-blue" /></div>
        <div class="stat-num">{{ $ringkasan['izin'] }}<small>hari</small></div>
        <div class="stat-bar bg-blue"></div>
    </article>
    <article class="card stat">
        <div class="stat-top">Sisa cuti <x-icon name="cal-heart" :size="20" class="c-gray" /></div>
        <div class="stat-num">{{ $ringkasan['sisa_cuti'] }}<small>hari</small></div>
        <div class="stat-bar bg-gray"></div>
    </article>
</div>

<section class="card" style="margin-top:28px">
    <div class="card-head">
        <div>
            <h2>Absensi terbaru</h2>
            <p>Catatan kehadiran terakhir kamu yang tersimpan.</p>
        </div>
        <a href="{{ route('kehadiran.index') }}" class="link-teal">Lihat semua riwayat <x-icon name="arrow-right" :size="14" :stroke="2.2" /></a>
    </div>

    @if ($terbaru->isEmpty())
        <div class="empty-state">
            <x-icon name="history" :size="28" />
            <h3>Belum ada catatan kehadiran</h3>
            <p>Riwayat absensi kamu akan tampil di sini setelah tercatat.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <colgroup><col style="width:28%"><col style="width:20%"><col style="width:20%"><col style="width:32%"></colgroup>
                <thead><tr><th>Tanggal</th><th>Jam masuk</th><th>Jam pulang</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach ($terbaru as $baris)
                        <tr>
                            <td>{{ $baris->tanggal->translatedFormat('l, d M Y') }}</td>
                            <td>{{ $baris->kehadiran?->waktu_masuk?->format('H:i') ?? '—' }}</td>
                            <td>{{ $baris->kehadiran?->waktu_keluar?->format('H:i') ?? '—' }}</td>
                            <td><span class="badge {{ $baris->kelas_badge }}">{{ $baris->status_tampil }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

<div class="info-bar" style="margin-top:24px">
    <span class="left"><x-icon name="info" :size="18" />Berhalangan hadir hari ini atau besok? Kamu dapat mengajukan izin atau sakit secara langsung.</span>
    <a href="{{ route('kehadiran.index', ['aksi' => 'izin']) }}">Ajukan izin / sakit <x-icon name="arrow-right" :size="14" :stroke="2.2" /></a>
</div>
@endsection
