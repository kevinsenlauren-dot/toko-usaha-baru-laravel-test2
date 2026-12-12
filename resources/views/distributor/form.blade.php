@extends('layouts.app')
@section('judul', $distributor ? 'Ubah Distributor' : 'Tambah Distributor')

@section('isi')
<form method="POST" action="{{ $distributor ? route('distributor.update', $distributor->id_distributor) : route('distributor.store') }}" class="row g-3" style="max-width: 640px">
    @csrf
    @if($distributor) @method('PUT') @endif

    <div class="col-12">
        <label class="form-label small fw-bold">Nama Distributor <span class="text-danger">*</span></label>
        <input type="text" name="nama_distributor" class="form-control rounded-3" maxlength="100" required value="{{ old('nama_distributor', $distributor->nama_distributor ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label small fw-bold">Kontak (telepon/WA)</label>
        <input type="text" name="kontak" class="form-control rounded-3" maxlength="50" value="{{ old('kontak', $distributor->kontak ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label small fw-bold">Alamat</label>
        <input type="text" name="alamat" class="form-control rounded-3" maxlength="255" value="{{ old('alamat', $distributor->alamat ?? '') }}">
    </div>

    <div class="col-12">
        <label class="form-label small fw-bold">Link Toko Online <span class="text-muted fw-normal">(opsional)</span></label>
        <input
            type="url"
            name="link"
            class="form-control rounded-3 @error('link') is-invalid @enderror"
            maxlength="500"
            inputmode="url"
            placeholder="https://shopee.co.id/nama-toko"
            value="{{ old('link', $distributor->link ?? '') }}"
        >
        <div class="form-text">Isi jika distributor memiliki toko online, misalnya Shopee. Gunakan URL lengkap yang diawali https://.</div>
        @error('link')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label small fw-bold">Catatan</label>
        <input type="text" name="catatan" class="form-control rounded-3" maxlength="255" value="{{ old('catatan', $distributor->catatan ?? '') }}" placeholder="mis. sales datang tiap Senin">
    </div>

    <div class="col-12 d-flex gap-2">
        <button class="btn btn-info text-white fw-bold rounded-3 px-4"><i class="bi bi-save"></i> Simpan</button>
        <a href="{{ route('distributor.index') }}" class="btn btn-outline-secondary rounded-3">Batal</a>
    </div>
</form>
@endsection
