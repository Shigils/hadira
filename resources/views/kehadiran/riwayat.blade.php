@extends('layouts.app')
@section('title', 'Riwayat Absensi — Hadira')
@section('heading', 'Riwayat Absensi')
@section('subheading', 'Lihat dan pantau catatan kehadiran kamu dengan mudah.')

@section('head_action')
    <a href="{{ route('kehadiran.index', ['bulan' => $bulan, 'aksi' => $bukaFormIzin ? null : 'izin']) }}" class="btn btn-primary btn-sm">
        <x-icon name="plus" :size="18" />Ajukan izin / sakit
    </a>
@endsectiona@extends('layouts.app')
@section('title', 'Riwayat Absensi — Hadira')
@section('heading', 'Riwayat Absensi')
@section('subheading', 'Lihat dan pantau catatan kehadiran kamu dengan mudah.')

@section('head_action')
    <a href="{{ route('kehadiran.index', ['bulan' => $bulan, 'aksi' => $bukaFormIzin ? null : 'izin']) }}" class="btn btn-primary btn-sm">
        <x-icon name="plus" :size="18" />Ajukan izin / sakit
    </a>
@endsection

@section('content')
@if ($bukaFormIzin)
    <section class="card" style="margin-bottom:24px;border:1px solid #CBE4E8">
        <div class="card-head">
            <div>
                <h2>Ajukan izin atau sakit</h2>
                <p>Lengkapi tanggal dan alasan ketidakhadiran untuk dicatat pada jadwal kamu.</p>
            </div>
            <a href="{{ route('kehadiran.index', ['bulan' => $bulan]) }}" class="btn btn-outline btn-sm">
                <x-icon name="close" :size="16" />Tutup
            </a>
        </div>

        <form action="{{ route('kehadiran.izin') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="tanggal-izin">Tanggal</label>
                    <div class="control">
                        <input id="tanggal-izin" type="date" name="tanggal" value="{{ old('tanggal', today()->toDateString()) }}" required>
                    </div>
                </div>
                <div class="field">
                    <label for="jenis-izin">Jenis pengajuan</label>
                    <div class="control">
                        <select id="jenis-izin" name="jenis" required>
                            <option value="Izin" @selected(old('jenis') === 'Izin')>Izin</option>
                            <option value="Sakit" @selected(old('jenis') === 'Sakit')>Sakit</option>
                        </select>
                        <x-icon name="chevron-down" :size="16" />
                    </div>
                </div>
                <div class="field full">
                    <label for="catatan-izin">Keterangan</label>
                    <div class="control">
                        <input id="catatan-izin" type="text" name="catatan" maxlength="150" value="{{ old('catatan') }}" placeholder="Contoh: Keperluan keluarga / istirahat dokter" required>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <small>Pengajuan tidak dapat dibuat pada tanggal yang sudah memiliki absen masuk.</small>
                <div class="group">
                    <a href="{{ route('kehadiran.index', ['bulan' => $bulan]) }}" class="btn btn-outline btn-sm">Batal</a>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan pengajuan</button>
                </div>
            </div>
        </form>
    </section>
@endif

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
        <div class="stat-top">Izin &amp; sakit <x-icon name="file-check" :size="20" class="c-blue" /></div>
        <div class="stat-num">{{ $ringkasan['izin'] + $ringkasan['sakit'] }}<small>hari</small></div>
        <div class="stat-bar bg-blue"></div>
    </article>
    <article class="card stat">
        <div class="stat-top">Tanpa keterangan <x-icon name="cal-x" :size="20" class="c-gray" /></div>
        <div class="stat-num">{{ $ringkasan['tanpa_keterangan'] }}<small>hari</small></div>
        <div class="stat-bar bg-gray"></div>
    </article>
</div>

<section class="card" style="margin-top:28px">
    <div class="card-head">
        <div>
            <h2>Catatan kehadiran</h2>
            <p>Periode {{ $periode }}</p>
        </div>
        <a href="{{ route('kehadiran.unduh', request()->query()) }}" class="btn btn-outline btn-sm">
            <x-icon name="download" :size="18" />Unduh laporan CSV
        </a>
    </div>

    <form class="filter-row" method="GET" action="{{ route('kehadiran.index') }}">
        <div class="control sm">
            <input type="month" name="bulan" value="{{ $bulan }}" aria-label="Bulan">
        </div>
        <div class="control sm select">
            <select name="status" aria-label="Status">
                <option value="">Semua status</option>
                <option value="hadir" @selected($status === 'hadir')>Hadir</option>
                <option value="terlambat" @selected($status === 'terlambat')>Terlambat</option>
                <option value="izin" @selected($status === 'izin')>Izin</option>
                <option value="sakit" @selected($status === 'sakit')>Sakit</option>
                <option value="tanpa-keterangan" @selected($status === 'tanpa-keterangan')>Tanpa keterangan</option>
                <option value="terjadwal" @selected($status === 'terjadwal')>Terjadwal</option>
            </select>
            <x-icon name="chevron-down" :size="16" />
        </div>
        <button type="submit" class="btn btn-teal btn-sm">Terapkan</button>
        @if (request()->hasAny(['bulan', 'status']))
            <a href="{{ route('kehadiran.index') }}" class="btn btn-outline btn-sm">Atur ulang</a>
        @endif
        <span class="count">{{ $total }} catatan kehadiran</span>
    </form>

    @if ($riwayat->isEmpty())
        <div class="empty-state">
            <x-icon name="history" :size="28" />
            <h3>Belum ada catatan kehadiran</h3>
            <p>Tidak ditemukan data pada periode atau filter yang dipilih.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table row54">
                <colgroup><col style="width:25%"><col style="width:16%"><col style="width:16%"><col style="width:19%"><col style="width:24%"></colgroup>
                <thead><tr><th>Tanggal</th><th>Jam masuk</th><th>Jam pulang</th><th>Status</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @foreach ($riwayat as $baris)
                        <tr>
                            <td>{{ $baris->tanggal->translatedFormat('l, d M Y') }}</td>
                            <td>{{ $baris->kehadiran?->waktu_masuk?->format('H:i') ?? '—' }}</td>
                            <td>{{ $baris->kehadiran?->waktu_keluar?->format('H:i') ?? '—' }}</td>
                            <td><span class="badge {{ $baris->kelas_badge }}">{{ $baris->status_tampil }}</span></td>
                            <td>{{ $baris->keterangan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $riwayat->links() }}
    @endif
</section>

<div class="info-bar" style="margin-top:24px">
    <span class="left"><x-icon name="help" :size="18" />Lihat jadwal kerja mendatang kamu pada halaman Jadwal Saya.</span>
    <a href="{{ route('penjadwalan.saya') }}">Lihat jadwal saya <x-icon name="arrow-right" :size="14" :stroke="2.2" /></a>
</div>
@endsection


@section('content')
@if ($bukaFormIzin)
    <section class="card" style="margin-bottom:24px;border:1px solid #CBE4E8">
        <div class="card-head">
            <div>
                <h2>Ajukan izin atau sakit</h2>
                <p>Lengkapi tanggal dan alasan ketidakhadiran untuk dicatat pada jadwal kamu.</p>
            </div>
            <a href="{{ route('kehadiran.index', ['bulan' => $bulan]) }}" class="btn btn-outline btn-sm">
                <x-icon name="close" :size="16" />Tutup
            </a>
        </div>

        <form action="{{ route('kehadiran.izin') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="tanggal-izin">Tanggal</label>
                    <div class="control">
                        <input id="tanggal-izin" type="date" name="tanggal" value="{{ old('tanggal', today()->toDateString()) }}" required>
                    </div>
                </div>
                <div class="field">
                    <label for="jenis-izin">Jenis pengajuan</label>
                    <div class="control">
                        <select id="jenis-izin" name="jenis" required>
                            <option value="Izin" @selected(old('jenis') === 'Izin')>Izin</option>
                            <option value="Sakit" @selected(old('jenis') === 'Sakit')>Sakit</option>
                        </select>
                        <x-icon name="chevron-down" :size="16" />
                    </div>
                </div>
                <div class="field full">
                    <label for="catatan-izin">Keterangan</label>
                    <div class="control">
                        <input id="catatan-izin" type="text" name="catatan" maxlength="150" value="{{ old('catatan') }}" placeholder="Contoh: Keperluan keluarga / istirahat dokter" required>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <small>Pengajuan tidak dapat dibuat pada tanggal yang sudah memiliki absen masuk.</small>
                <div class="group">
                    <a href="{{ route('kehadiran.index', ['bulan' => $bulan]) }}" class="btn btn-outline btn-sm">Batal</a>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan pengajuan</button>
                </div>
            </div>
        </form>
    </section>
@endif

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
        <div class="stat-top">Izin &amp; sakit <x-icon name="file-check" :size="20" class="c-blue" /></div>
        <div class="stat-num">{{ $ringkasan['izin'] + $ringkasan['sakit'] }}<small>hari</small></div>
        <div class="stat-bar bg-blue"></div>
    </article>
    <article class="card stat">
        <div class="stat-top">Tanpa keterangan <x-icon name="cal-x" :size="20" class="c-gray" /></div>
        <div class="stat-num">{{ $ringkasan['tanpa_keterangan'] }}<small>hari</small></div>
        <div class="stat-bar bg-gray"></div>
    </article>
</div>

<section class="card" style="margin-top:28px">
    <div class="card-head">
        <div>
            <h2>Catatan kehadiran</h2>
            <p>Periode {{ $periode }}</p>
        </div>
        <a href="{{ route('kehadiran.unduh', request()->query()) }}" class="btn btn-outline btn-sm">
            <x-icon name="download" :size="18" />Unduh laporan CSV
        </a>
    </div>

    <form class="filter-row" method="GET" action="{{ route('kehadiran.index') }}">
        <div class="control sm">
            <input type="month" name="bulan" value="{{ $bulan }}" aria-label="Bulan">
        </div>
        <div class="control sm select">
            <select name="status" aria-label="Status">
                <option value="">Semua status</option>
                <option value="hadir" @selected($status === 'hadir')>Hadir</option>
                <option value="terlambat" @selected($status === 'terlambat')>Terlambat</option>
                <option value="izin" @selected($status === 'izin')>Izin</option>
                <option value="sakit" @selected($status === 'sakit')>Sakit</option>
                <option value="tanpa-keterangan" @selected($status === 'tanpa-keterangan')>Tanpa keterangan</option>
                <option value="terjadwal" @selected($status === 'terjadwal')>Terjadwal</option>
            </select>
            <x-icon name="chevron-down" :size="16" />
        </div>
        <button type="submit" class="btn btn-teal btn-sm">Terapkan</button>
        @if (request()->hasAny(['bulan', 'status']))
            <a href="{{ route('kehadiran.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
        <span class="count">{{ $total }} catatan kehadiran</span>
    </form>

    @if ($riwayat->isEmpty())
        <div class="empty-state">
            <x-icon name="history" :size="28" />
            <h3>Belum ada catatan kehadiran</h3>
            <p>Tidak ditemukan data pada periode atau filter yang dipilih.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table row54">
                <colgroup><col style="width:25%"><col style="width:16%"><col style="width:16%"><col style="width:19%"><col style="width:24%"></colgroup>
                <thead><tr><th>Tanggal</th><th>Jam masuk</th><th>Jam pulang</th><th>Status</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @foreach ($riwayat as $baris)
                        <tr>
                            <td>{{ $baris->tanggal->translatedFormat('l, d M Y') }}</td>
                            <td>{{ $baris->kehadiran?->waktu_masuk?->format('H:i') ?? '—' }}</td>
                            <td>{{ $baris->kehadiran?->waktu_keluar?->format('H:i') ?? '—' }}</td>
                            <td><span class="badge {{ $baris->kelas_badge }}">{{ $baris->status_tampil }}</span></td>
                            <td>{{ $baris->keterangan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $riwayat->links() }}
    @endif
</section>

<div class="info-bar" style="margin-top:24px">
    <span class="left"><x-icon name="help" :size="18" />Lihat jadwal kerja mendatang kamu pada halaman Jadwal Saya.</span>
    <a href="{{ route('penjadwalan.saya') }}">Lihat jadwal saya <x-icon name="arrow-right" :size="14" :stroke="2.2" /></a>
</div>
@endsection
