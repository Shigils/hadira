@extends('layouts.app')
@section('title', 'Beranda · Hadira')
@section('heading', 'Hai '.$namaDepan.', ini kartu hadirmu')
@section('subheading', $tanggal.' · Selamat '.$salam.'!')

@php
    $pengguna = auth()->user();
    $kehadiranHariIni = $hariIni?->kehadiran;
    $jamPulang = substr((string) $hariIni?->jadwal?->jam_pulang, 0, 5);
    $pulangAwal = $aksi === 'keluar' && $jamPulang !== '' && $jamSekarang < $jamPulang;
    $absenBaru = session('absen_tercatat');
    // Kartu langsung menghadap sisi "Ajukan izin" bila isian izin sebelumnya gagal divalidasi
    $bukaIzin = $errors->hasAny(['jenis', 'tanggal_mulai', 'tanggal_selesai', 'alasan']);
    // Setelah pengajuan terkirim, kartu menghadap tiket izin supaya stempel "menunggu" langsung terlihat
    $sisiIzin = $bukaIzin || session('izin_terkirim') || request()->boolean('izin');
    $sisaCutiBisaDiajukan = max(0, $ringkasan['sisa_cuti'] - $ringkasan['cuti_menunggu']);
@endphp

@section('content')
<section class="tiket-area {{ $absenBaru ? 'baru-dicap' : '' }}" data-tiket>
    {{-- Tanpa JavaScript, checkbox ini yang membalik kartu (lihat .tiket-toggle di pages.css) --}}
    <input type="checkbox" id="tiket-balik" class="tiket-toggle sr-only" @checked($sisiIzin) aria-label="Balik kartu ke sisi ajukan izin">

    <div class="tiket">
        {{-- ===== Sisi depan: absen ===== --}}
        <div class="tiket-sisi tiket-depan" aria-label="Kartu absen">
            <div class="tiket-utama">
                <div class="tiket-label">Kartu hadir · {{ $hariIni?->tanggal?->translatedFormat('d M Y') ?? now()->translatedFormat('d M Y') }}</div>
                <div class="tiket-nama">{{ $pengguna->nama }}</div>
                <div class="tiket-posisi">{{ $pengguna->label_posisi }}</div>

                <dl class="tiket-info">
                    <div>
                        <dt>Shift</dt>
                        <dd>{{ $hariIni?->jadwal?->nama ?? '—' }}</dd>
                    </div>
                    <div class="{{ $kehadiranHariIni?->waktu_masuk ? 'terisi' : '' }}">
                        <dt>Masuk</dt>
                        <dd>{{ $kehadiranHariIni?->waktu_masuk?->format('H:i') ?? substr((string) $hariIni?->jadwal?->jam_masuk, 0, 5) ?: '—' }}</dd>
                    </div>
                    <div class="{{ $kehadiranHariIni?->waktu_keluar ? 'terisi' : '' }}">
                        <dt>Pulang</dt>
                        <dd>{{ $kehadiranHariIni?->waktu_keluar?->format('H:i') ?? ($jamPulang ?: '—') }}</dd>
                    </div>
                </dl>

                <div class="tiket-lokasi">
                    <span class="titik" aria-hidden="true"></span>
                    @if ($kehadiranHariIni)
                        <span>Masuk dari</span> <x-lokasi-absen :kehadiran="$kehadiranHariIni" />
                    @else
                        <span>Absen di area {{ $lokasiKantor }}. Lokasi dicek otomatis saat kamu absen.</span>
                    @endif
                </div>

                {{-- Stempel: dicap saat absen tercatat (beranimasi jatuh sekali tepat setelah absen) --}}
                @if ($kehadiranHariIni?->waktu_masuk)
                    <div class="cap cap-masuk {{ $absenBaru === 'masuk' ? 'jatuh' : '' }}" aria-hidden="true">
                        <span><b>HADIR</b><small>{{ $kehadiranHariIni->waktu_masuk->format('d.m · H:i') }}</small></span>
                    </div>
                @endif
                @if ($kehadiranHariIni?->waktu_keluar)
                    <div class="cap cap-pulang {{ $absenBaru === 'keluar' ? 'jatuh' : '' }}" aria-hidden="true">
                        <span><b>PULANG</b><small>{{ $kehadiranHariIni->waktu_keluar->format('d.m · H:i') }}</small></span>
                    </div>
                @endif
                @if ($aksi === 'libur' && $hariIni)
                    <div class="cap cap-libur" aria-hidden="true">
                        <span><b>{{ mb_strtoupper($hariIni->status->nama) }}</b><small>{{ $hariIni->tanggal->format('d.m.Y') }}</small></span>
                    </div>
                @endif
            </div>

            <div class="tiket-potongan">
                <div class="tiket-jam">
                    <small>{{ $hariIni ? $hariIni->status_tampil : 'Belum terjadwal' }}</small>
                    {{ $jamSekarang }}
                </div>

                @if ($aksi === 'masuk' && $hariIni)
                    <p class="tiket-pesan">Shift {{ $hariIni->jadwal?->rentang_jam }} WIB. Geser tombolnya sampai ujung untuk absen masuk.</p>
                    <form action="{{ route('kehadiran.masuk', $hariIni) }}" method="POST" data-absen class="geser" data-geser>
                        @csrf
                        <input type="hidden" name="latitude">
                        <input type="hidden" name="longitude">
                        <input type="hidden" name="akurasi">
                        <span class="geser-isi" aria-hidden="true"></span>
                        <button type="submit" class="geser-knob" aria-label="Absen masuk sekarang">
                            <x-icon name="chevron-right" :size="24" :stroke="2.4" />
                        </button>
                        <span class="geser-teks" aria-hidden="true">Geser untuk masuk</span>
                    </form>
                @elseif ($aksi === 'keluar' && $kehadiranHariIni)
                    <p class="tiket-pesan">
                        {{ $pulangAwal ? 'Jam kerja selesai pukul '.$jamPulang.' WIB. Pulang lebih awal butuh konfirmasi.' : 'Jam kerja selesai. Geser untuk absen pulang.' }}
                    </p>
                    @if ($pulangAwal)
                        {{-- Konfirmasi dulu bila pulang sebelum jam kerja selesai, supaya tidak tercatat karena salah geser --}}
                        <details class="konfirmasi-pulang">
                            <summary class="geser geser-pulang" data-geser aria-label="Absen pulang sekarang">
                                <span class="geser-isi" aria-hidden="true"></span>
                                <span class="geser-knob"><x-icon name="chevron-right" :size="24" :stroke="2.4" /></span>
                                <span class="geser-teks" aria-hidden="true">Geser untuk pulang</span>
                            </summary>
                            <div class="konfirmasi-isi">
                                <p>Jam kerja selesai pukul <strong>{{ $jamPulang }} WIB</strong>. Yakin pulang lebih awal?</p>
                                <form action="{{ route('kehadiran.keluar', $kehadiranHariIni) }}" method="POST" data-absen>
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="latitude">
                                    <input type="hidden" name="longitude">
                                    <input type="hidden" name="akurasi">
                                    <button type="submit" class="btn btn-teal btn-sm btn-block">Ya, catat pulang</button>
                                </form>
                            </div>
                        </details>
                    @else
                        <form action="{{ route('kehadiran.keluar', $kehadiranHariIni) }}" method="POST" data-absen class="geser geser-pulang" data-geser>
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="latitude">
                            <input type="hidden" name="longitude">
                            <input type="hidden" name="akurasi">
                            <span class="geser-isi" aria-hidden="true"></span>
                            <button type="submit" class="geser-knob" aria-label="Absen pulang sekarang">
                                <x-icon name="chevron-right" :size="24" :stroke="2.4" />
                            </button>
                            <span class="geser-teks" aria-hidden="true">Geser untuk pulang</span>
                        </form>
                    @endif
                @else
                    @php
                        [$judulDiam, $teksDiam] = match (true) {
                            $aksi === 'selesai' => ['Absensi hari ini selesai', 'Jam masuk dan pulang sudah tercatat. Sampai besok!'],
                            $aksi === 'libur' && $hariIni !== null => ['Tercatat '.$hariIni->status->nama, 'Hari ini tidak perlu absen.'],
                            default => ['Tidak ada jadwal', 'Belum ada jadwal kerja untuk hari ini.'],
                        };
                    @endphp
                    <p class="tiket-pesan">{{ $teksDiam }}</p>
                    <div class="geser geser-diam">
                        <x-icon :name="$aksi === 'selesai' ? 'check' : 'calendar'" :size="20" :stroke="2.2" />{{ $judulDiam }}
                    </div>
                @endif
            </div>
        </div>

        {{-- ===== Sisi belakang: tiket izin (status pengajuan terakhir, atau isian pengajuan baru) ===== --}}
        <div class="tiket-sisi tiket-belakang" aria-label="Kartu ajukan izin">
            @if ($pengajuanTerakhir)
                {{-- Tanpa JavaScript: checkbox ini menukar tiket status dengan isian pengajuan baru --}}
                <input type="checkbox" id="izin-baru" class="izin-baru-toggle sr-only" @checked($bukaIzin) aria-label="Buat pengajuan baru">

                <div class="izin-mode izin-status">
                    <div class="tiket-utama">
                        <div class="tiket-label">Tiket izin · diajukan {{ $pengajuanTerakhir->created_at->translatedFormat('d M Y') }}</div>
                        <div class="tiket-nama">{{ $pengajuanTerakhir->jenis }} {{ $pengajuanTerakhir->jumlah_hari }} hari</div>
                        <div class="tiket-posisi">{{ $pengajuanTerakhir->alasan }}</div>

                        <dl class="tiket-info">
                            <div>
                                <dt>Mulai</dt>
                                <dd>{{ $pengajuanTerakhir->tanggal_mulai->translatedFormat('d M') }}</dd>
                            </div>
                            <div>
                                <dt>Selesai</dt>
                                <dd>{{ $pengajuanTerakhir->tanggal_selesai->translatedFormat('d M') }}</dd>
                            </div>
                            <div>
                                <dt>Jenis</dt>
                                <dd>{{ $pengajuanTerakhir->jenis }}</dd>
                            </div>
                        </dl>

                        <div class="tiket-lokasi">
                            <span class="titik" aria-hidden="true"></span>
                            @if ($pengajuanTerakhir->status === \App\Models\PengajuanIzin::MENUNGGU)
                                <span>Menunggu keputusan admin. Stempel muncul setelah diproses.</span>
                            @elseif ($pengajuanTerakhir->catatan_admin)
                                <span>Catatan admin: {{ $pengajuanTerakhir->catatan_admin }}</span>
                            @else
                                <span>Diproses {{ $pengajuanTerakhir->pemroses?->nama ?? 'admin' }} pada {{ $pengajuanTerakhir->diproses_pada?->translatedFormat('d M Y · H:i') }}</span>
                            @endif
                        </div>

                        @php
                            [$kelasCap, $teksCap, $tanggalCap] = match ($pengajuanTerakhir->status) {
                                \App\Models\PengajuanIzin::DISETUJUI => ['cap-disetujui', 'DISETUJUI', $pengajuanTerakhir->diproses_pada?->format('d.m.Y')],
                                \App\Models\PengajuanIzin::DITOLAK => ['cap-ditolak', 'DITOLAK', $pengajuanTerakhir->diproses_pada?->format('d.m.Y')],
                                default => ['cap-menunggu', 'MENUNGGU', 'sedang ditinjau'],
                            };
                        @endphp
                        <div class="cap cap-izin {{ $kelasCap }} segar" aria-hidden="true">
                            <span><b>{{ $teksCap }}</b><small>{{ $tanggalCap }}</small></span>
                        </div>
                    </div>

                    <div class="tiket-potongan">
                        <div class="tiket-jam tiket-jam-teks">
                            <small>Status pengajuan</small>
                            {{ match ($pengajuanTerakhir->status) { \App\Models\PengajuanIzin::DISETUJUI => 'Disetujui', \App\Models\PengajuanIzin::DITOLAK => 'Ditolak', default => 'Menunggu' } }}
                        </div>
                        <p class="tiket-pesan">
                            @if ($pengajuanTerakhir->status === \App\Models\PengajuanIzin::MENUNGGU)
                                Admin akan meninjau pengajuanmu. Kabarnya muncul di notifikasi.
                            @elseif ($pengajuanTerakhir->status === \App\Models\PengajuanIzin::DISETUJUI)
                                Selamat, {{ mb_strtolower($pengajuanTerakhir->jenis) }} kamu disetujui. Tanggal tersebut tidak perlu absen.
                            @else
                                Pengajuan ditolak. Kamu tetap terjadwal masuk pada tanggal tersebut.
                            @endif
                        </p>
                        <label for="izin-baru" class="btn btn-block tiket-kirim">
                            <x-icon name="plus" :size="18" />Ajukan baru
                        </label>
                    </div>
                </div>
            @endif

            <form action="{{ route('kehadiran.izin') }}" method="POST" class="izin-mode izin-form tiket-izin" id="form-izin-beranda">
                @csrf
                <input type="hidden" name="dari" value="beranda">
                <div class="tiket-utama">
                    <div class="tiket-label">Tiket izin · baru</div>
                    <div class="tiket-nama">Nggak bisa masuk?</div>
                    <div class="tiket-posisi">Isi tiketnya, lalu geser untuk mengajukan. Admin langsung dapat kabar.</div>

                    <div class="tiket-info izin-isian">
                        <div>
                            <label for="izin-jenis">Jenis</label>
                            <select id="izin-jenis" name="jenis" required>
                                <option value="Izin" @selected(old('jenis') === 'Izin')>Izin</option>
                                <option value="Sakit" @selected(old('jenis') === 'Sakit')>Sakit</option>
                                <option value="Cuti" @selected(old('jenis') === 'Cuti')>Cuti (bisa {{ $sisaCutiBisaDiajukan }} hari)</option>
                            </select>
                            @error('jenis') <small class="field-error">{{ $message }}</small> @enderror
                        </div>
                        <div>
                            <label for="izin-mulai">Mulai</label>
                            <input id="izin-mulai" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', today()->toDateString()) }}" min="{{ today()->subDays(7)->toDateString() }}" required>
                            @error('tanggal_mulai') <small class="field-error">{{ $message }}</small> @enderror
                        </div>
                        <div>
                            <label for="izin-selesai">Selesai</label>
                            <input id="izin-selesai" type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" min="{{ today()->subDays(7)->toDateString() }}" aria-describedby="izin-selesai-bantuan">
                            <small id="izin-selesai-bantuan" class="isian-bantuan">kosongkan bila 1 hari</small>
                            @error('tanggal_selesai') <small class="field-error">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="tiket-lokasi izin-alasan">
                        <label for="izin-alasan" class="sr-only">Alasan</label>
                        <x-icon name="edit" :size="18" />
                        <input id="izin-alasan" type="text" name="alasan" maxlength="150" value="{{ old('alasan') }}" placeholder="Tulis alasan, contoh: keperluan keluarga / surat dokter" required>
                    </div>
                    @error('alasan') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="tiket-potongan">
                    <div class="tiket-jam">
                        <small>Sisa cuti tahunan</small>
                        {{ $ringkasan['sisa_cuti'] }}<span class="satuan">hari</span>
                    </div>
                    <p class="tiket-pesan">
                        @if ($ringkasan['cuti_menunggu'] > 0)
                            {{ $ringkasan['cuti_menunggu'] }} hari cuti masih menunggu persetujuan.
                        @else
                            Izin dan cuti untuk hari ini atau setelahnya. Sakit boleh mundur 7 hari.
                        @endif
                    </p>
                    <div class="geser geser-izin" data-geser>
                        <span class="geser-isi" aria-hidden="true"></span>
                        <button type="submit" class="geser-knob" aria-label="Kirim pengajuan">
                            <x-icon name="chevron-right" :size="24" :stroke="2.4" />
                        </button>
                        <span class="geser-teks" aria-hidden="true">Geser untuk ajukan</span>
                    </div>
                    @if ($pengajuanTerakhir)
                        <label for="izin-baru" class="izin-kembali">Batal, lihat status pengajuan</label>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Pegangan untuk memutar kartu: tarik ke atas/bawah (dengan JavaScript) atau klik --}}
    <label for="tiket-balik" class="tiket-pegangan" data-pegangan>
        <span class="garis" aria-hidden="true"></span>
        <span class="ke-izin"><x-icon name="arrow-up-right" :size="16" :stroke="2.2" />
            @if ($pengajuanTerakhir && $pengajuanTerakhir->status !== \App\Models\PengajuanIzin::MENUNGGU && $pengajuanTerakhir->diproses_pada?->gt(now()->subDays(3)))
                Tarik ke atas · pengajuanmu sudah {{ $pengajuanTerakhir->status }}
            @elseif ($pengajuanTerakhir)
                Tarik ke atas · lihat tiket izin
            @else
                Tarik ke atas · ajukan izin
            @endif
        </span>
        <span class="ke-absen"><x-icon name="fingerprint" :size="16" :stroke="2" />Tarik ke bawah · kembali ke absen</span>
    </label>
</section>

<section class="card bulan-kamu">
    <div class="card-head">
        <div>
            <h2>Bulan kamu</h2>
            <p>{{ $bulanLabel }} · warna stempel di pita pekan ini mengikuti stempel ini</p>
        </div>
    </div>

    <div class="stempel-ringkas">
        <div class="stempel-bulat hadir"><b>{{ $ringkasan['hadir'] }}</b><span>Hadir</span></div>
        <div class="stempel-bulat telat"><b>{{ $ringkasan['terlambat'] }}</b><span>Terlambat</span></div>
        <div class="stempel-bulat izin"><b>{{ $ringkasan['izin'] }}</b><span>Izin &amp; sakit</span></div>
        <div class="stempel-bulat cuti"><b>{{ $ringkasan['sisa_cuti'] }}</b><span>Sisa cuti</span></div>
    </div>
    @if ($ringkasan['cuti_menunggu'] > 0)
        <p class="stat-note bulan-catatan">{{ $ringkasan['cuti_menunggu'] }} hari cuti menunggu persetujuan</p>
    @endif

    {{-- Pita pekan ini: yang sudah lewat dicap stempel, yang akan datang berisi jam shift --}}
    <div class="pita-pekan" aria-label="Pekan ini">
        @foreach ($pekanIni as $sel)
            @php
                $tanggalSel = $sel['tanggal'];
                $jadwalSel = $sel['jadwal'];
                $sudahTerjadi = $jadwalSel && ($tanggalSel->lt(today()) || $jadwalSel->kehadiran !== null
                    || in_array($jadwalSel->status->nama, \App\Models\PenjadwalanPengguna::STATUS_TIDAK_HADIR, true));
                $jenisStempel = $jadwalSel ? match ($jadwalSel->kelas_badge) {
                    'badge-hadir' => 'hadir',
                    'badge-terlambat' => 'telat',
                    'badge-izin', 'badge-sakit' => 'izin',
                    'badge-cuti' => 'cuti',
                    default => 'kosong',
                } : null;
            @endphp
            <div class="pita-hari {{ $tanggalSel->isToday() ? 'hari-ini' : '' }} {{ $jadwalSel ? '' : 'libur' }}">
                <small>{{ $tanggalSel->isToday() ? 'Hari ini' : $tanggalSel->translatedFormat('D') }}</small>
                <b>{{ $tanggalSel->format('j') }}</b>
                @if (! $jadwalSel)
                    <span class="pita-isi">libur</span>
                @elseif ($sudahTerjadi)
                    <span class="stempel-mini {{ $jenisStempel }}" title="{{ $jadwalSel->status_tampil }}"><span class="sr-only">{{ $jadwalSel->status_tampil }}</span></span>
                @else
                    <span class="pita-isi pita-jam">{{ substr((string) $jadwalSel->jadwal->jam_masuk, 0, 5) }}</span>
                @endif
            </div>
        @endforeach
    </div>
    <div class="pita-tautan">
        <a href="{{ route('kehadiran.index') }}"><x-icon name="arrow-left" :size="16" :stroke="2.2" />Riwayat lengkap</a>
        <a href="{{ route('penjadwalan.saya') }}">Jadwal mendatang<x-icon name="arrow-right" :size="16" :stroke="2.2" /></a>
    </div>
</section>

{{-- JavaScript hanya di beranda karyawan: mengambil lokasi GPS saat absen, lalu geser & putar kartu. Tanpa JS semuanya tetap bisa diklik. --}}
<script src="{{ asset('js/lokasi-absen.js') }}?v={{ @filemtime(public_path('js/lokasi-absen.js')) }}" defer></script>
<script src="{{ asset('js/kartu-hadir.js') }}?v={{ @filemtime(public_path('js/kartu-hadir.js')) }}" defer></script>
@endsection
