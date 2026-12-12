<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi Kasir - Toko Usaha Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        .kategori-select {
            min-height: 38px;
            cursor: pointer;
        }
        .kategori-select:focus {
            border-color: #0dcaf0;
            box-shadow: 0 0 0 .2rem rgba(13, 202, 240, .25);
        }
        .alert-stok-habis {
            color: #842029;
            background: #f8d7da;
            border: 1px solid #f1aeb5;
            border-left: 5px solid #dc3545;
            box-shadow: 0 .2rem .6rem rgba(220, 53, 69, .08);
        }
    </style>
</head>
<body class="bg-light">

@php
    $link_kembali = \App\Models\SesiLogin::adalahAdmin() ? route('dashboard.admin') : route('dashboard.kasir');
@endphp

<div class="container my-lg-4 bg-white p-3 p-lg-4 rounded-lg-4 shadow-sm min-vh-100">
    
    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ $link_kembali }}" class="btn btn-outline-secondary rounded-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="mb-0 fw-bold text-info">Kasir & Input Pesanan</h4>
                <small class="text-muted">Kasir: <b>{{ \App\Models\SesiLogin::nama() }}</b></small>
            </div>
        </div>
        <span class="badge bg-info-subtle text-info border border-info px-3 py-2 rounded-pill d-none d-sm-inline">
            {{ date('d M Y') }}
        </span>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <strong>{{ session('success') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-stok-habis rounded-3 py-2 small d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-octagon-fill fs-5"></i><strong>{{ session('warning') }}</strong>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-stok-habis rounded-3 py-2 small d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-octagon-fill fs-5"></i><strong>{{ session('error') }}</strong>
        </div>
    @endif

    <!-- KONTEN UTAMA 2 KOLOM -->
    <div class="row g-4">
        
        <!-- KOLOM KIRI: KATALOG PILIH PRODUK -->
        <div class="col-12 col-lg-7">
            <!-- PENCARIAN PRODUK + FILTER KATEGORI -->
            <form method="GET" action="{{ route('transaksi.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-12 col-md-6">
                        <label for="cariProduk" class="form-label small fw-semibold mb-1">Cari Produk</label>
                        <input
                            type="text"
                            id="cariProduk"
                            name="cari"
                            class="form-control rounded-3"
                            placeholder="Nama atau kode produk..."
                            value="{{ $cari }}"
                        >
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="filterKategori" class="form-label small fw-semibold mb-1">Kategori</label>
                        <select id="filterKategori" name="kategori" class="form-select bg-info text-white border-info fw-bold rounded-3 kategori-select">
                            <option value="" style="background-color: #fff; color: #212529;">Semua Kategori</option>
                            @foreach($kategoris as $namaKategori)
                                <option value="{{ $namaKategori }}" style="background-color: #fff; color: #212529;" {{ $kategori === $namaKategori ? 'selected' : '' }}>
                                    {{ $namaKategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex align-items-end">
                        <button class="btn btn-info text-white fw-bold rounded-3 w-100" type="submit">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                    @if($cari !== '' || $kategori !== '')
                        <div class="col-12">
                            <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset Pencarian
                            </a>
                        </div>
                    @endif
                </div>
            </form>

            <div class="row g-2 overflow-y-auto pe-1" style="max-height: 520px;">
                @forelse($barang as $b)
                    @php $habis = ($b->stok_akhir <= 0); @endphp
                    <div class="col-6 col-md-4">
                        <div class="card h-100 rounded-4 shadow-sm border {{ $habis ? 'bg-light opacity-75' : 'border-secondary-subtle' }}">
                            <div class="card-body p-3 d-flex flex-column justify-content-between">
                                <div>
                                    <span class="badge bg-secondary-subtle text-dark mb-1" style="font-size: 0.7rem;">{{ $b->kategori }}</span>
                                    <h6 class="fw-bold text-dark mb-1 small">{{ $b->nama_barang }}</h6>
                                    <div class="fw-bold text-info mb-1">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</div>
                                    <div class="small {{ $habis ? 'text-danger fw-bold' : 'text-muted' }}">
                                        Stok: {{ $b->stok_akhir }} {{ $b->satuan }}
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('transaksi.tambah') }}" class="mt-2">
                                    @csrf
                                    <input type="hidden" name="id_barang" value="{{ $b->id_barang }}">
                                    <button type="submit" class="btn btn-sm w-100 rounded-3 fw-bold {{ $habis ? 'btn-secondary disabled' : 'btn-info text-white' }}" {{ $habis ? 'disabled' : '' }}>
                                        @if($habis)
                                            Stok Habis
                                        @else
                                            <i class="bi bi-plus-lg"></i> Tambah
                                        @endif
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-5">Produk tidak ditemukan.</div>
                @endforelse
            </div>
        </div>

        <!-- KOLOM KANAN: KERANJANG & PEMBAYARAN -->
        <div class="col-12 col-lg-5">
            <div class="bg-secondary-subtle rounded-4 p-3 p-lg-4 d-flex flex-column justify-content-between h-100">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-info mb-0"><i class="bi bi-cart3"></i> Keranjang Belanja</h5>
                        <span class="badge bg-info text-white rounded-pill">{{ count($keranjang) }} Jenis</span>
                    </div>

                    <div class="bg-white rounded-3 p-2 mb-3 overflow-y-auto" style="max-height: 260px;">
                        @php $grand_total = 0; @endphp
                        @forelse($keranjang as $id_brg => $item)
                            @php 
                                $subtotal = $item['harga_jual'] * $item['jumlah'];
                                $grand_total += $subtotal;
                            @endphp
                            <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
                                <div style="max-width: 55%;">
                                    <div class="fw-semibold small text-truncate">{{ $item['nama_barang'] }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        Rp {{ number_format($item['harga_jual'], 0, ',', '.') }} x {{ $item['jumlah'] }}
                                    </div>
                                    <div class="fw-bold text-info small">Rp {{ number_format($subtotal, 0, ',', '.') }}</div>
                                </div>

                                <div class="d-flex align-items-center gap-1">
                                    <a href="{{ route('transaksi.qty', ['aksi' => 'kurang', 'id' => $id_brg]) }}" class="btn btn-sm btn-outline-secondary px-2 py-0" aria-label="Kurangi jumlah">-</a>

                                    <form method="POST" action="{{ route('transaksi.qty.update', ['id' => $id_brg]) }}" class="d-flex align-items-center">
                                        @csrf
                                        <input
                                            type="number"
                                            name="jumlah"
                                            value="{{ $item['jumlah'] }}"
                                            min="1"
                                            max="{{ $item['stok_maks'] }}"
                                            step="1"
                                            required
                                            class="form-control form-control-sm text-center fw-bold px-1"
                                            style="width: 58px;"
                                            aria-label="Jumlah {{ $item['nama_barang'] }}"
                                            title="Ketik jumlah barang lalu tekan Enter"
                                            onchange="this.form.requestSubmit()"
                                        >
                                    </form>

                                    <a href="{{ route('transaksi.qty', ['aksi' => 'tambah', 'id' => $id_brg]) }}" class="btn btn-sm btn-outline-info px-2 py-0" aria-label="Tambah jumlah">+</a>
                                    <a href="{{ route('transaksi.qty', ['aksi' => 'hapus', 'id' => $id_brg]) }}" class="btn btn-sm btn-outline-danger px-2 py-0 ms-1" title="Hapus"><i class="bi bi-trash"></i></a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4 small">
                                Belum ada barang dipilih.<br>Klik tombol <b>+ Tambah</b> pada produk di samping.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Ringkasan & Form Pembayaran -->
                <form method="POST" action="{{ route('transaksi.bayar') }}">
                    @csrf
                    <input type="hidden" name="total_harga" id="total_harga" value="{{ $grand_total }}">
                    
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark">TOTAL TAGIHAN</span>
                        <span class="fs-4 fw-bold text-info">Rp {{ number_format($grand_total, 0, ',', '.') }}</span>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold mb-1">Uang Tunai Diterima (Rp)</label>
                        <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control form-control-lg rounded-3 fw-bold" placeholder="0" min="{{ $grand_total }}" required {{ ($grand_total == 0) ? 'disabled' : '' }}>
                    </div>

                    <div class="d-flex justify-content-between align-items-center bg-white rounded-3 p-2 px-3 mb-3">
                        <span class="small fw-semibold text-muted">Kembalian</span>
                        <span class="fw-bold text-success fs-5" id="teks_kembalian">Rp 0</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold mb-1"><i class="bi bi-envelope"></i> Kirim nota ke email pelanggan <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="email" name="email_pelanggan" class="form-control rounded-3" maxlength="100" placeholder="pelanggan@email.com" value="{{ old('email_pelanggan') }}">
                        <div class="form-text">Kosongkan bila tidak perlu. Nota cetak tetap bisa dibuka setelah transaksi.</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-info text-white fw-bold btn-lg rounded-3" {{ ($grand_total == 0) ? 'disabled' : '' }}>
                            <i class="bi bi-cash-coin"></i> Bayar & Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const inputBayar = document.getElementById('jumlah_bayar');
    const totalHarga = parseFloat(document.getElementById('total_harga').value) || 0;
    const teksKembalian = document.getElementById('teks_kembalian');

    if (inputBayar) {
        inputBayar.addEventListener('input', function() {
            const bayar = parseFloat(this.value) || 0;
            const kembali = bayar - totalHarga;
            if (kembali >= 0) {
                teksKembalian.textContent = 'Rp ' + kembali.toLocaleString('id-ID');
                teksKembalian.classList.remove('text-danger');
                teksKembalian.classList.add('text-success');
            } else {
                teksKembalian.textContent = 'Kurang Rp ' + Math.abs(kembali).toLocaleString('id-ID');
                teksKembalian.classList.remove('text-success');
                teksKembalian.classList.add('text-danger');
            }
        });
    }
</script>
</body>
</html>