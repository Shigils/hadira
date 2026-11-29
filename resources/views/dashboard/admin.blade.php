@extends('layouts.app')
@section('title', 'Dashboard Admin — Hadira')
@section('heading', 'Selamat ' . $salam . ', ' . $namaDepan)
@section('subheading', 'Pantau kehadiran seluruh tim dan aktivitas operasional pada ' . $tanggal . '.')

@section('head_action')
    <a href="{{ route('pengguna.index') }}" class="btn btn-primary btn-sm">
        <x-icon name="users" :size="18" />Kelola karyawan
    </a>
@endsection

@section('content')
<div class="stats">
    <article class="card stat">
        <div class="stat-top">Karyawan aktif <x-icon name="users" :size="20" class="c-blue" /></div>
        <div class="stat-num">{{ $ringkasan['karyawan_aktif'] }}<small>orang</small></div>
        <div class="stat-bar bg-blue"></div>
    </article>
    <article class="card stat">
        <div class="stat-top">Hadir hari ini <x-icon name="cal-check" :size="20" class="c-green" /></div>
        <div class="stat-num">{{ $ringkasan['sudah_absen'] }}<small>orang</small></div>
        <div class="stat-bar bg-green"></div>
    </article>
    <article class="card stat">
        <div class="stat-top">Belum absen <x-icon name="clock" :size="20" class="c-amber" /></div>
        <div class="stat-num">{{ $ringkasan['belum_absen'] }}<small>orang</small></div>
        <div class="stat-bar bg-amber"></div>
    </article>
    <article class="card stat">
        <div class="stat-top">Izin &amp; sakit <x-icon name="file-check" :size="20" class="c-gray" /></div>
        <div class="stat-num">{{ $ringkasan['izin_sakit'] }}<small>orang</small></div>
        <div class="stat-bar bg-gray"></div>
    </article>
</div>

<div class="summary-layout">
    <section class="card">
        <div class="card-head">
            <div>
                <h2>Kehadiran tim</h2>
                <p>7 hari terakhir · jumlah karyawan hadir &amp; terlambat</p>
            </div>
            <span class="badge badge-izin">{{ $ringkasan['karyawan_aktif'] }} karyawan aktif</span>
        </div>

        <div class="chart" role="img" aria-label="Grafik kehadiran 7 hari terakhir">
            @foreach ($grafikMingguan as $titik)
                <div class="chart-col">
                    <strong>{{ $titik['jumlah'] }}</strong>
                    <div class="chart-bar {{ $titik['hari_ini'] ? 'today' : '' }}" style="height: {{ $titik['tinggi'] }}px" title="{{ $titik['tanggal'] }}: {{ $titik['jumlah'] }} hadir"></div>
                    <span>{{ $titik['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="card">
        <div class="card-head">
            <div>
                <h2>Aktivitas terbaru</h2>
                <p>Pencatatan kehadiran terkini di workspace</p>
            </div>
        </div>

        @if ($aktivitasTerbaru->isEmpty())
            <div class="empty-state" style="padding:20px 10px">
                <x-icon name="check" :size="24" />
                <h3>Workspace siap digunakan</h3>
                <p>Aktivitas absensi tim akan muncul secara otomatis di sini.</p>
            </div>
        @else
            <div class="activity-list">
                @foreach ($aktivitasTerbaru as $item)
                    <div class="activity-item">
                        <span class="icon-box" style="width:36px;height:36px;flex-shrink:0">
                            <x-icon name="clock" :size="18" />
                        </span>
                        <div>
                            <p>
                                <strong>{{ $item->penjadwalan->pengguna->nama }}</strong>
                                melakukan absen {{ $item->waktu_keluar ? 'pulang' : 'masuk' }}
                            </p>
                            <small>
                                {{ ($item->waktu_keluar ?? $item->waktu_masuk)->translatedFormat('d M Y · H:i') }} WIB
                            </small>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>

<section class="card" style="margin-top:24px">
    <div class="card-head">
        <div>
            <h2>Absensi hari ini</h2>
            <p>Pantau status kehadiran seluruh anggota tim yang terjadwal hari ini.</p>
        </div>
        <a href="{{ route('kehadiran.index') }}" class="link-teal">Buka rekap riwayat <x-icon name="arrow-right" :size="14" :stroke="2.2" /></a>
    </div>

    @if ($jadwalHariIni->isEmpty())
        <div class="empty-state">
            <x-icon name="calendar" :size="28" />
            <h3>Belum ada jadwal hari ini</h3>
            <p>Silakan tambahkan penjadwalan karyawan melalui menu Penjadwalan.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <colgroup><col style="width:28%"><col style="width:18%"><col style="width:16%"><col style="width:16%"><col style="width:22%"></colgroup>
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Jadwal</th>
                        <th>Jam masuk</th>
                        <th>Jam pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jadwalHariIni as $baris)
                        <tr>
                            <td>
                                <div class="person">
                                    <span class="avatar {{ $loop->even ? 'tint' : '' }}">{{ $baris->pengguna->inisial }}</span>
                                    <div>
                                        <strong>{{ $baris->pengguna->nama }}</strong>
                                        <small>{{ $baris->pengguna->label_posisi }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $baris->jadwal->nama }}</td>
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
    <span class="left"><x-icon name="calendar" :size="18" />Atur shift dan penugasan jadwal kerja tim dengan mudah dari panel Penjadwalan.</span>
    <a href="{{ route('penjadwalan.create') }}">Tugaskan jadwal <x-icon name="arrow-right" :size="14" :stroke="2.2" /></a>
</div>
@endsection
