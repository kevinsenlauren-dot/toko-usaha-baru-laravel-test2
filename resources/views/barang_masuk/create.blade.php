@extends('layouts.app')
@section('judul', 'Catat Barang Masuk')
@section('subjudul', 'Stok bertambah otomatis setelah disimpan')

@section('isi')
@if(count($distributor) === 0)
    <div class="alert alert-warning">Belum ada distributor aktif. <a href="{{ route('distributor.create') }}" class="fw-bold">Tambahkan distributor</a> terlebih dahulu.</div>
@else
<form method="POST" action="{{ route('barang-masuk.store') }}" id="form-masuk">
    @csrf
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <label class="form-label small fw-bold">Distributor <span class="text-danger">*</span></label>
            <select name="id_distributor" class="form-select rounded-3" required>
                <option value="">-- Pilih distributor --</option>
                @foreach($distributor as $d)
                    <option value="{{ $d->id_distributor }}" @selected(old('id_distributor') == $d->id_distributor)>{{ $d->nama_distributor }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Tanggal Masuk <span class="text-danger">*</span></label>
            <input type="date" name="tanggal" class="form-control rounded-3" required value="{{ old('tanggal', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}">
        </div>
        <div class="col-md-5">
            <label class="form-label small fw-bold">No. Nota Distributor (opsional)</label>
            <input type="text" name="no_referensi" class="form-control rounded-3" maxlength="50" value="{{ old('no_referensi') }}">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small" id="tabel-item">
            <thead class="table-light"><tr><th style="min-width:240px">Barang</th><th style="width:110px">Jumlah</th><th style="width:170px">Harga Beli / satuan (Rp)</th><th class="text-end" style="width:150px">Subtotal</th><th style="width:50px"></th></tr></thead>
            <tbody id="baris-item"></tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end fw-bold">TOTAL PENGELUARAN</td>
                    <td class="text-end fw-bold text-info fs-6" id="grand-total">Rp 0</td><td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <button type="button" class="btn btn-outline-info rounded-3 mb-3" id="btn-tambah"><i class="bi bi-plus-lg"></i> Tambah Baris Barang</button>

    <div class="mb-3" style="max-width:640px">
        <label class="form-label small fw-bold">Catatan (opsional)</label>
        <input type="text" name="catatan" class="form-control rounded-3" maxlength="255" value="{{ old('catatan') }}">
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-info text-white fw-bold rounded-3 px-4"><i class="bi bi-save"></i> Simpan Barang Masuk</button>
        <a href="{{ route('barang-masuk.index') }}" class="btn btn-outline-secondary rounded-3">Batal</a>
    </div>
</form>
@endif
@endsection

@push('skrip')
<script>
    const barang  = @json($barang);
    const awal    = @json(old('item', [['id_barang' => '', 'jumlah' => '', 'harga_beli' => '']]));
    const tbody   = document.getElementById('baris-item');
    let counter   = 0;

    function rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

    function hitung() {
        let total = 0;
        tbody.querySelectorAll('tr').forEach(tr => {
            const q = parseFloat(tr.querySelector('.in-jumlah').value) || 0;
            const h = parseFloat(tr.querySelector('.in-harga').value) || 0;
            tr.querySelector('.sub').textContent = rupiah(q * h);
            total += q * h;
        });
        document.getElementById('grand-total').textContent = rupiah(total);
    }

    function tambahBaris(data) {
        const i = counter++;
        const tr = document.createElement('tr');
        const opsi = barang.map(b =>
            `<option value="${b.id_barang}" ${String(data.id_barang) === String(b.id_barang) ? 'selected' : ''}>${b.nama_barang} (${b.kode_barang}) - ${b.satuan}</option>`
        ).join('');
        tr.innerHTML = `
            <td><select name="item[${i}][id_barang]" class="form-select form-select-sm" required>
                <option value="">-- Pilih barang --</option>${opsi}</select></td>
            <td><input type="number" name="item[${i}][jumlah]" class="form-control form-control-sm in-jumlah" min="1" required value="${data.jumlah ?? ''}"></td>
            <td><input type="number" name="item[${i}][harga_beli]" class="form-control form-control-sm in-harga" min="1" required value="${data.harga_beli ?? ''}"></td>
            <td class="text-end sub">Rp 0</td>
            <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger btn-hapus" title="Hapus baris"><i class="bi bi-trash"></i></button></td>`;
        tbody.appendChild(tr);
        hitung();
    }

    document.getElementById('btn-tambah')?.addEventListener('click', () => tambahBaris({}));
    tbody.addEventListener('input', hitung);
    tbody.addEventListener('click', e => {
        const btn = e.target.closest('.btn-hapus');
        if (btn && tbody.querySelectorAll('tr').length > 1) { btn.closest('tr').remove(); hitung(); }
    });

    if (document.getElementById('form-masuk')) {
        Object.values(awal).forEach(d => tambahBaris(d));
    }
</script>
@endpush
