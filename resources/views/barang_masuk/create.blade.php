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

@php
    $itemAwal = old('item', [['id_barang' => '', 'jumlah' => '', 'harga_beli' => '']]);
@endphp

@push('skrip')
<script>
(() => {
    const form = document.getElementById('form-masuk');
    // Halaman ini juga dapat tampil saat belum ada distributor aktif.
    if (!form) return;

    const daftarBarang = @json($barang);
    const dataAwal = @json($itemAwal);
    const tbody = document.getElementById('baris-item');
    const totalEl = document.getElementById('grand-total');
    const tombolTambah = document.getElementById('btn-tambah');
    let counter = 0;

    function rupiah(nilai) {
        return 'Rp ' + Math.round(nilai).toLocaleString('id-ID');
    }

    function hitung() {
        let total = 0;
        tbody.querySelectorAll('tr').forEach((baris) => {
            const jumlah = Number(baris.querySelector('.in-jumlah').value) || 0;
            const harga = Number(baris.querySelector('.in-harga').value) || 0;
            const subtotal = jumlah * harga;
            baris.querySelector('.sub').textContent = rupiah(subtotal);
            total += subtotal;
        });
        totalEl.textContent = rupiah(total);
    }

    function tambahBaris(data = {}) {
        const index = counter++;
        const baris = document.createElement('tr');
        const selBarang = document.createElement('select');
        selBarang.name = `item[${index}][id_barang]`;
        selBarang.className = 'form-select form-select-sm';
        selBarang.required = true;

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = '-- Pilih barang --';
        selBarang.appendChild(placeholder);

        daftarBarang.forEach((barang) => {
            const opsi = document.createElement('option');
            opsi.value = barang.id_barang;
            opsi.textContent = `${barang.nama_barang} (${barang.kode_barang}) - ${barang.satuan}`;
            opsi.selected = String(data.id_barang ?? '') === String(barang.id_barang);
            selBarang.appendChild(opsi);
        });

        const inputJumlah = document.createElement('input');
        inputJumlah.type = 'number';
        inputJumlah.name = `item[${index}][jumlah]`;
        inputJumlah.className = 'form-control form-control-sm in-jumlah';
        inputJumlah.min = '1';
        inputJumlah.step = '1';
        inputJumlah.required = true;
        inputJumlah.value = data.jumlah ?? '';

        const inputHarga = document.createElement('input');
        inputHarga.type = 'number';
        inputHarga.name = `item[${index}][harga_beli]`;
        inputHarga.className = 'form-control form-control-sm in-harga';
        inputHarga.min = '1';
        inputHarga.step = '1';
        inputHarga.required = true;
        inputHarga.value = data.harga_beli ?? '';

        const kolomBarang = document.createElement('td');
        kolomBarang.appendChild(selBarang);
        const kolomJumlah = document.createElement('td');
        kolomJumlah.appendChild(inputJumlah);
        const kolomHarga = document.createElement('td');
        kolomHarga.appendChild(inputHarga);
        const kolomSubtotal = document.createElement('td');
        kolomSubtotal.className = 'text-end sub';
        kolomSubtotal.textContent = 'Rp 0';
        const kolomHapus = document.createElement('td');
        kolomHapus.className = 'text-end';
        const tombolHapus = document.createElement('button');
        tombolHapus.type = 'button';
        tombolHapus.className = 'btn btn-sm btn-outline-danger btn-hapus';
        tombolHapus.title = 'Hapus baris';
        tombolHapus.innerHTML = '<i class="bi bi-trash"></i>';
        kolomHapus.appendChild(tombolHapus);

        baris.append(kolomBarang, kolomJumlah, kolomHarga, kolomSubtotal, kolomHapus);
        tbody.appendChild(baris);
        hitung();
    }

    tombolTambah.addEventListener('click', () => tambahBaris());
    tbody.addEventListener('input', hitung);
    tbody.addEventListener('change', hitung);
    tbody.addEventListener('click', (event) => {
        const tombol = event.target.closest('.btn-hapus');
        if (!tombol) return;
        if (tbody.querySelectorAll('tr').length <= 1) {
            alert('Minimal harus ada satu baris barang.');
            return;
        }
        tombol.closest('tr').remove();
        hitung();
    });

    // Cegah klik ganda yang dapat mengirim pencatatan dua kali.
    form.addEventListener('submit', (event) => {
        if (!form.reportValidity()) {
            event.preventDefault();
            return;
        }
        const tombolSimpan = form.querySelector('button[type="submit"], button:not([type])');
        if (tombolSimpan) {
            tombolSimpan.disabled = true;
            tombolSimpan.dataset.teksAwal = tombolSimpan.textContent.trim();
            tombolSimpan.textContent = 'Menyimpan...';
        }
    });

    (Array.isArray(dataAwal) && dataAwal.length ? dataAwal : [{}]).forEach(tambahBaris);
})();
</script>
@endpush
