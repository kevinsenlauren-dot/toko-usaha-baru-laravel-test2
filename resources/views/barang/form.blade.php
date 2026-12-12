@extends('layouts.app')
@section('judul', $barang ? 'Ubah Barang' : 'Tambah Barang')
@section('subjudul', $barang ? $barang->kode_barang : 'Data barang baru')

@section('isi')
<form method="POST" action="{{ $barang ? route('barang.update', $barang->id_barang) : route('barang.store') }}" class="row g-3" style="max-width: 760px">
    @csrf
    @if($barang) @method('PUT') @endif

    <div class="col-md-4">
        <label class="form-label small fw-bold">Kode Barang</label>
        <input type="text" name="kode_barang" class="form-control rounded-3" maxlength="30"
               value="{{ old('kode_barang', $barang->kode_barang ?? '') }}" {{ $barang ? 'required' : '' }}
               placeholder="{{ $barang ? '' : 'Kosongkan = otomatis' }}">
    </div>
    <div class="col-md-8">
        <label class="form-label small fw-bold">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" name="nama_barang" class="form-control rounded-3" maxlength="120" required value="{{ old('nama_barang', $barang->nama_barang ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-bold">Kategori</label>
        <input type="text" name="kategori" list="daftar-kategori" class="form-control rounded-3" maxlength="50" value="{{ old('kategori', $barang->kategori ?? '') }}">
        <datalist id="daftar-kategori">@foreach($kategori as $k)<option value="{{ $k }}">@endforeach</datalist>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-bold">Merek</label>
        <input type="text" name="merek" class="form-control rounded-3" maxlength="50" value="{{ old('merek', $barang->merek ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-bold">Variasi</label>
        <input type="text" name="variasi" class="form-control rounded-3" maxlength="50" value="{{ old('variasi', $barang->variasi ?? '') }}" placeholder="mis. B / K / 1 Ltr">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-bold">Satuan <span class="text-danger">*</span></label>
        <input type="text" name="satuan" list="daftar-satuan" class="form-control rounded-3" maxlength="20" required value="{{ old('satuan', $barang->satuan ?? '') }}">
        <datalist id="daftar-satuan"><option value="Pcs"><option value="Botol"><option value="Jerigen"><option value="Bungkus"><option value="Kg"><option value="Sak"><option value="Pouch"></datalist>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-bold">Stok Minimum <span class="text-danger">*</span></label>
        <input type="number" name="stok_minimum" min="0" class="form-control rounded-3" required value="{{ old('stok_minimum', $barang->stok_minimum ?? 5) }}">
        <div class="form-text">Peringatan muncul bila stok &le; angka ini.</div>
    </div>

    @if(!$barang)
        <div class="col-md-4">
            <label class="form-label small fw-bold">Harga Jual (Rp) <span class="text-danger">*</span></label>
            <input type="number" name="harga_jual" min="0" class="form-control rounded-3" required value="{{ old('harga_jual') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Stok Awal</label>
            <input type="number" name="stok_awal" min="0" class="form-control rounded-3" value="{{ old('stok_awal', 0) }}">
            <div class="form-text">Isi bila barang sudah ada di rak.</div>
        </div>
    @else
        <div class="col-md-4">
            <label class="form-label small fw-bold">Harga Jual</label>
            <div class="form-control rounded-3 bg-light">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</div>
            <div class="form-text">Ubah lewat menu <a href="{{ route('harga.index', ['cari' => $barang->kode_barang]) }}">Harga Jual</a> agar riwayat tercatat.</div>
        </div>
    @endif

    <div class="col-12 d-flex gap-2">
        <button class="btn btn-info text-white fw-bold rounded-3 px-4"><i class="bi bi-save"></i> Simpan</button>
        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary rounded-3">Batal</a>
    </div>
</form>
@endsection
