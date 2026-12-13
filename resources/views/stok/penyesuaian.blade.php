@extends('layouts.app')
@section('judul', 'Penyesuaian Stok')
@section('subjudul', 'Samakan stok sistem dengan hasil hitung fisik di gudang/rak')

@section('isi')
<div class="row g-4">
    <div class="col-12 col-lg-5">
        <div class="bg-secondary-subtle rounded-4 p-3 p-lg-4">
            <h6 class="fw-bold text-info mb-3">Form Penyesuaian</h6>
            <form method="POST" action="{{ route('stok.penyesuaian.simpan') }}" onsubmit="return confirm('Simpan penyesuaian stok ini?')">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Barang <span class="text-danger">*</span></label>
                    <select name="id_barang" id="pilih-barang" class="form-select rounded-3" required>
                        <option value="">-- Pilih barang --</option>
                        @foreach($barang as $b)
                            <option value="{{ $b->id_barang }}" data-stok="{{ $b->stok_akhir }}" data-satuan="{{ $b->satuan }}" @selected(old('id_barang') == $b->id_barang)>
                                {{ $b->nama_barang }} ({{ $b->kode_barang }}){{ $b->status_aktif ? '' : ' - nonaktif' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex justify-content-between bg-white rounded-3 p-2 px-3 mb-3">
                    <span class="small text-muted fw-semibold">Stok di sistem</span>
                    <span class="fw-bold" id="stok-sistem">-</span>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Stok Fisik (hasil hitung) <span class="text-danger">*</span></label>
                    <input type="number" name="stok_fisik" id="stok-fisik" min="0" class="form-control rounded-3" required value="{{ old('stok_fisik') }}">
                </div>
                <div class="d-flex justify-content-between bg-white rounded-3 p-2 px-3 mb-3">
                    <span class="small text-muted fw-semibold">Selisih</span>
                    <span class="fw-bold" id="selisih">-</span>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Alasan Selisih <span class="text-danger">*</span></label>
                    <input type="text" name="alasan" list="alasan-umum" class="form-control rounded-3" maxlength="255" required value="{{ old('alasan') }}" placeholder="mis. lupa dicatat, rusak, stok awal">
                    <datalist id="alasan-umum"><option value="Stok awal / pendataan pertama"><option value="Barang masuk belum tercatat"><option value="Penjualan belum tercatat"><option value="Barang rusak / kedaluwarsa"><option value="Salah hitung sebelumnya"></datalist>
                </div>
                <div class="d-grid"><button class="btn btn-info text-white fw-bold rounded-3"><i class="bi bi-clipboard-check"></i> Simpan Penyesuaian</button></div>
            </form>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <h6 class="fw-bold text-info">Riwayat Penyesuaian (50 terakhir)</h6>
        <div class="table-responsive" style="max-height: 520px">
            <table class="table table-sm small align-middle">
                <thead class="table-light"><tr><th>Waktu</th><th>Barang</th><th class="text-end">Sistem</th><th class="text-end">Fisik</th><th class="text-end">Selisih</th><th>Alasan</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                @forelse($log as $l)
                    <tr>
                        <td class="text-nowrap">{{ date('d/m/y H:i', strtotime($l->tanggal)) }}<div class="text-muted" style="font-size:.7rem">{{ $l->nama_lengkap }}</div></td>
                        <td class="fw-semibold">{{ $l->nama_barang }}</td>
                        <td class="text-end">{{ $l->stok_sistem }}</td>
                        <td class="text-end">{{ $l->stok_fisik }}</td>
                        <td class="text-end fw-bold {{ $l->selisih < 0 ? 'text-danger' : ($l->selisih > 0 ? 'text-success' : 'text-muted') }}">{{ $l->selisih > 0 ? '+' : '' }}{{ $l->selisih }}</td>
                        <td>{{ $l->alasan }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('stok.penyesuaian.hapus', $l->id_opname) }}" onsubmit="return confirm('Hapus riwayat penyesuaian ini secara permanen dari database? Stok terkini tidak akan berubah.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Hapus riwayat"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada penyesuaian stok.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('skrip')
<script>
    const pilih = document.getElementById('pilih-barang');
    const fisik = document.getElementById('stok-fisik');
    function perbarui() {
        const opt = pilih.options[pilih.selectedIndex];
        const sistemEl = document.getElementById('stok-sistem');
        const selEl = document.getElementById('selisih');
        if (!opt || !opt.value) { sistemEl.textContent = '-'; selEl.textContent = '-'; selEl.className = 'fw-bold'; return; }
        const sistem = parseInt(opt.dataset.stok) || 0;
        sistemEl.textContent = sistem + ' ' + opt.dataset.satuan;
        if (fisik.value === '') { selEl.textContent = '-'; selEl.className = 'fw-bold'; return; }
        const s = (parseInt(fisik.value) || 0) - sistem;
        selEl.textContent = (s > 0 ? '+' : '') + s;
        selEl.className = 'fw-bold ' + (s < 0 ? 'text-danger' : (s > 0 ? 'text-success' : 'text-muted'));
    }
    pilih.addEventListener('change', perbarui);
    fisik.addEventListener('input', perbarui);
    perbarui();
</script>
@endpush
