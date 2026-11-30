@extends('layouts.app')
@section('title', 'Beranda Admin · Hadira')
@section('heading', 'Hai '.$namaDepan.', ini yang perlu kamu urus')
@section('subheading', $tanggal.' · Selamat '.$salam.'!')

@section('head_action')
    <a href="{{ route('pengajuan.index') }}" class="btn btn-primary btn-sm">
        <x-icon name="file-check" :size="18" />Pengajuan izin
        @if ($ringkasan['pengajuan_menunggu'] > 0)
            <span class="pill-count">{{ $ringkasan['pengajuan_menunggu'] }}</span>
        @endif
    </a>
@endsection

@php
    $terjadwal = max(1, $ringkasan['terjadwal']);
    $persenHadir = (int) round($ringkasan['sudah_absen'] / $terjadwal * 100);
    $jumlahUrusan = $ringkasan['pengajuan_menunggu'] + ($ringkasan['lokasi_belum_valid'] > 0 ? 1 : 0) + ($ringkasan['lupa_pulang'] > 0 ? 1 : 0);
@endphp

@section('content')
<div class="admin-atas">
    <section class="kartu-gelap">
        <h2>Kehadiran hari ini</h2>
        <div class="angka-besar">{{ $ringkasan['sudah_absen'] }}<small>dari {{ $ringkasan['terjadwal'] }} terjadwal sudah absen</small></div>
        <div class="bar-segmen" role="img" aria-label="{{ $ringkasan['sudah_absen'] }} sudah absen, {{ $ringkasan['izin_sakit'] }} izin, sakit atau cuti, {{ $ringkasan['belum_absen'] }} belum absen">
            <i style="width: {{ $ringkasan['sudah_absen'] / $terjadwal * 100 }}%; background: var(--matcha-500)"></i>
            <i style="width: {{ $ringkasan['izin_sakit'] / $terjadwal * 100 }}%; background: #A99CF0"></i>
            <i style="width: {{ $ringkasan['belum_absen'] / $terjadwal * 100 }}%; background: #ffffff40"></i>
        </div>
        <div class="legenda-gelap">
            <div><i style="background: var(--matcha-500)"></i>Sudah absen<b>{{ $ringkasan['sudah_absen'] }}</b></div>
            <div><i style="background: #A99CF0"></i>Izin/sakit/cuti<b>{{ $ringkasan['izin_sakit'] }}</b></div>
            <div><i style="background: #ffffff60"></i>Belum absen<b>{{ $ringkasan['belum_absen'] }}</b></div>
            <div><i style="background: #fff"></i>Karyawan aktif<b>{{ $ringkasan['karyawan_aktif'] }}</b></div>
        </div>
        <a href="{{ route('penjadwalan.create') }}" class="tautan-gelap">Tugaskan jadwal <x-icon name="arrow-right" :size="14" :stroke="2.2" /></a>
        <span class="persen-ornamen" aria-hidden="true">{{ $persenHadir }}%</span>
    </section>

    <section class="card kotak-urusan">
        <div class="card-head">
            <div>
                <h2>Kotak urusan</h2>
                <p>Pengajuan dan catatan absen yang perlu kamu tindak lanjuti.</p>
            </div>
            <span class="badge {{ $jumlahUrusan > 0 ? 'badge-terlambat' : 'badge-hadir' }}">{{ $jumlahUrusan > 0 ? $jumlahUrusan.' belum selesai' : 'Semua beres' }}</span>
        </div>

        @forelse ($pengajuanMenunggu as $pengajuan)
            <div class="urusan">
                <span class="avatar {{ $loop->even ? 'tint' : '' }}">{{ $pengajuan->pengguna->inisial }}</span>
                <div class="urusan-isi">
                    <strong>{{ $pengajuan->pengguna->nama }} · {{ mb_strtolower($pengajuan->jenis) }} {{ $pengajuan->jumlah_hari }} hari</strong>
                    <small>{{ $pengajuan->label_tanggal }} · {{ $pengajuan->alasan }}</small>
                </div>
                <div class="approve-actions">
                    <details class="popover-wrap">
                        <summary class="btn btn-outline btn-xs">Tolak</summary>
                        <form class="popover-panel" action="{{ route('pengajuan.tolak', $pengajuan) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <h4>Tolak pengajuan?</h4>
                            <div class="control sm" style="margin:8px 0 10px">
                                <input type="text" name="catatan_admin" maxlength="150" placeholder="Alasan penolakan (opsional)" aria-label="Alasan penolakan">
                            </div>
                            <button type="submit" class="btn btn-danger btn-xs btn-block">Ya, tolak</button>
                        </form>
                    </details>
                    <form action="{{ route('pengajuan.setujui', $pengajuan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-teal btn-xs"><x-icon name="check" :size="15" :stroke="2.4" />Setujui</button>
                    </form>
                </div>
            </div>
        @empty
            @if ($ringkasan['lokasi_belum_valid'] === 0 && $ringkasan['lupa_pulang'] === 0)
                <div class="empty-state" style="padding:24px 10px">
                    <x-icon name="check" :size="26" />
                    <h3>Tidak ada yang menunggu</h3>
                    <p>Pengajuan baru dan catatan absen yang janggal akan muncul di sini.</p>
                </div>
            @endif
        @endforelse

        @if ($ringkasan['lokasi_belum_valid'] > 0)
            <a href="{{ route('kehadiran.index') }}" class="urusan urusan-tautan">
                <span class="icon-box warna-telat"><x-icon name="pin" :size="20" /></span>
                <div class="urusan-isi">
                    <strong>{{ $ringkasan['lokasi_belum_valid'] }} absen hari ini lokasinya tidak terverifikasi</strong>
                    <small>Izin lokasi ditolak atau GPS lemah. Cek di rekap riwayat.</small>
                </div>
                <x-icon name="chevron-right" :size="18" />
            </a>
        @endif
        @if ($ringkasan['lupa_pulang'] > 0)
            <a href="{{ route('kehadiran.index') }}" class="urusan urusan-tautan">
                <span class="icon-box warna-izin"><x-icon name="clock" :size="20" /></span>
                <div class="urusan-isi">
                    <strong>{{ $ringkasan['lupa_pulang'] }} catatan tanpa absen pulang</strong>
                    <small>Dalam 30 hari terakhir. Hubungi karyawan untuk koreksi.</small>
                </div>
                <x-icon name="chevron-right" :size="18" />
            </a>
        @endif

        @if ($ringkasan['pengajuan_menunggu'] > $pengajuanMenunggu->count())
            <a href="{{ route('pengajuan.index') }}" class="link-teal" style="margin-top:14px">Lihat semua {{ $ringkasan['pengajuan_menunggu'] }} pengajuan <x-icon name="arrow-right" :size="14" :stroke="2.2" /></a>
        @endif
    </section>
</div>

<div class="admin-tengah">
    <section class="card">
        <div class="card-head">
            <div>
                <h2>Baru melewati gerbang</h2>
                <p>Absen masuk dan pulang terbaru dari seluruh tim</p>
            </div>
        </div>

        @if ($aktivitasTerbaru->isEmpty())
            <div class="empty-state" style="padding:20px 10px">
                <x-icon name="check" :size="24" />
                <h3>Sistem siap digunakan</h3>
                <p>Aktivitas absensi tim akan muncul secara otomatis di sini.</p>
            </div>
        @else
            <div class="gerbang">
                @foreach ($aktivitasTerbaru as $item)
                    @php
                        $pulang = $item->waktu_keluar !== null;
                        $telat = ! $pulang && $item->penjadwalan->terlambat;
                    @endphp
                    <div class="tiket-mini {{ $telat ? 'telat' : '' }} {{ $loop->first ? 'terbaru' : '' }}">
                        <span class="nama">{{ \Illuminate\Support\Str::of($item->penjadwalan->pengguna->nama)->words(2, '') }}</span>
                        <b>{{ ($item->waktu_keluar ?? $item->waktu_masuk)->format('H:i') }}</b>
                        <small>{{ $pulang ? 'pulang' : ($telat ? 'masuk · terlambat' : 'masuk · tepat') }} · {{ ($item->waktu_keluar ?? $item->waktu_masuk)->translatedFormat('d M') }}</small>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="card">
        <div class="card-head">
            <div>
                <h2>Kehadiran tim</h2>
                <p>7 hari terakhir · jumlah karyawan hadir</p>
            </div>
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
</div>

<section class="card" style="margin-top:20px">
    <div class="card-head">
        <div>
            <h2>Absensi hari ini</h2>
            <p>Status kehadiran seluruh anggota tim yang terjadwal hari ini.</p>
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
                            <td>
                                <div class="lokasi-cell">
                                    {{ $baris->kehadiran?->waktu_masuk?->format('H:i') ?? '—' }}
                                    <x-lokasi-absen :kehadiran="$baris->kehadiran" />
                                </div>
                            </td>
                            <td>{{ $baris->kehadiran?->waktu_keluar?->format('H:i') ?? '—' }}</td>
                            <td><span class="badge {{ $baris->kelas_badge }}">{{ $baris->status_tampil }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
