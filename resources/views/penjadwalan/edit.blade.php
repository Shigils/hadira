@extends('layouts.app')
@section('title', 'Ubah Penjadwalan — Hadira')
@section('heading', 'Ubah Penjadwalan')
@section('subheading', 'Perbarui jadwal kerja ' . $penjadwalan->pengguna->nama . '.')

@section('head_action')
    <a href="{{ route('penjadwalan.index') }}" class="btn btn-outline btn-sm">
        <x-icon name="arrow-left" :size="16" />Kembali
    </a>
@endsection

@section('content')
<form class="card" action="{{ route('penjadwalan.update', $penjadwalan) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-grid">
        <div class="field">
            <label>Karyawan</label>
            <div class="control readonly">
                <input type="text" value="{{ $penjadwalan->pengguna->nama }}" readonly>
            </div>
        </div>
        <div class="field">
            <label for="tanggal">Tanggal</label>
            <div class="control">
                <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', $penjadwalan->tanggal->format('Y-m-d')) }}" required>
            </div>
        </div>
        <div class="field">
            <label for="jadwal_id">Jadwal kerja</label>
            <div class="control">
                <select id="jadwal_id" name="jadwal_id" required>
                    @foreach ($jadwals as $j)
                        <option value="{{ $j->id }}" @selected((int) old('jadwal_id', $penjadwalan->jadwal_id) === $j->id)>
                            {{ $j->nama }} ({{ $j->rentang_jam }})
                        </option>
                    @endforeach
                </select>
                <x-icon name="chevron-down" :size="16" />
            </div>
        </div>
        <div class="field">
            <label for="status_id">Status jadwal</label>
            <div class="control">
                <select id="status_id" name="status_id" required>
                    @foreach ($statuses as $s)
                        <option value="{{ $s->id }}" @selected((int) old('status_id', $penjadwalan->status_id) === $s->id)>{{ $s->nama }}</option>
                    @endforeach
                </select>
                <x-icon name="chevron-down" :size="16" />
            </div>
        </div>
        <div class="field full">
            <label for="catatan">Catatan</label>
            <div class="control">
                <input id="catatan" type="text" name="catatan" value="{{ old('catatan', $penjadwalan->catatan) }}">
            </div>
        </div>
    </div>

    <div class="form-actions">
        <small>Tanggal tidak dapat diubah apabila karyawan sudah melakukan absensi.</small>
        <div class="group">
            <a href="{{ route('penjadwalan.index') }}" class="btn btn-outline btn-sm">Batal</a>
            <button type="submit" class="btn btn-primary btn-sm">Simpan perubahan</button>
        </div>
    </div>
</form>
@endsection
