<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Toko Usaha Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-lg-4 bg-white p-3 p-lg-4 rounded-lg-4 shadow-sm min-vh-100">
    
    <!-- HEADER -->

    <!-- NOTIFIKASI TRANSAKSI BERHASIL -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i>
            <strong>{{ session('success') }}</strong>
            @if(session('nota_id'))
                <a href="{{ route('transaksi.nota', session('nota_id')) }}" target="_blank" class="btn btn-sm btn-success ms-2"><i class="bi bi-printer"></i> Cetak Nota</a>
            @endif
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('email_ok'))
        <div class="alert alert-info py-2 small rounded-4"><i class="bi bi-envelope-check"></i> {{ session('email_ok') }}</div>
    @endif
    @if(session('email_gagal'))
        <div class="alert alert-warning py-2 small rounded-4"><i class="bi bi-envelope-exclamation"></i> {{ session('email_gagal') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger py-2 small rounded-4">{{ session('error') }}</div>
    @endif


    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="bi bi-person fs-3"></i>
            </div>
            <div>
                <h4 class="mb-0 fw-normal text-dark">{{ $nama_user }}</h4>
                <small class="text-muted d-none d-md-inline">Toko Usaha Baru &bull; Panel Administrator</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('pengguna.index') }}" class="text-secondary fs-3" title="Pengaturan & Kelola User">
                <i class="bi bi-gear-fill"></i>
            </a>
            <a href="{{ route('logout') }}" class="text-danger fs-3" title="Keluar" onclick="return confirm('Yakin ingin keluar?')">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="row g-4">
        
        <div class="col-12 col-lg-7 d-flex flex-column">
            <!-- Kartu Omset Hari Ini -->
            <div class="bg-info text-white rounded-4 p-4 mb-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="fw-bold small">OMSET HARI INI</span>
                    <span class="badge bg-white text-info rounded-pill px-2 py-1">
                        {{ $persen >= 0 ? '+' : '' }}{{ number_format($persen, 1, ',', '.') }}% vs kemarin
                    </span>
                </div>
                <h1 class="display-5 fw-bold mb-2">RP {{ number_format($omset, 0, ',', '.') }}</h1>
                <hr class="border-white border-2 opacity-75 mb-0">
            </div>

            <!-- Baris Statistik Tengah  -->
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <div class="card rounded-4 h-100 shadow-sm">
                        <div class="card-body p-3">
                            <div class="fw-bold text-info small">TRANSAKSI</div>
                            <div class="fw-bold text-info fs-3 my-1">{{ $jumlah_transaksi }} <span class="fs-5 fw-normal">Nota</span></div>
                            <div class="text-info small">{{ $total_item }} item terjual</div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card rounded-4 h-100 shadow-sm border-danger-subtle">
                        <div class="card-body p-3 d-flex justify-content-between align-items-stretch gap-2">
                            <!-- Sisi Kiri: Kelompok Ketiga Keterangan -->
                            <div class="d-flex flex-column justify-content-between">
                                <div>
                                    <div class="fw-bold text-danger small">STOK TIPIS</div>
                                    <div class="fw-bold text-danger fs-3 my-1">{{ $jumlah_stok_tipis }} <span class="fs-5 fw-normal">Barang</span></div>
                                </div>
                                <div class="text-muted small">Perlu restock segera</div>
                            </div>

                            <!-- Sisi Kanan: Tombol Besar Seukuran Tinggi Kartu -->
                            <a href="{{ route('stok.pesan') }}" class="btn btn-outline-danger rounded-4 d-flex align-items-center justify-content-center px-3" style="min-width: 68px;" title="Riwayat Pemesanan / Restock">
                                <i class="bi bi-clock-history fs-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pemasukan & Pengeluaran Bulan Berjalan (gaya kartu statistik) -->
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <div class="card rounded-4 h-100 shadow-sm">
                        <div class="card-body p-3">
                            <div class="fw-bold text-info small">PEMASUKAN</div>
                            <div class="fw-bold text-info fs-4 my-1">Rp {{ number_format($pemasukan_bulan, 0, ',', '.') }}</div>
                            <div class="text-info small">{{ $nama_bulan }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card rounded-4 h-100 shadow-sm border-danger-subtle">
                        <div class="card-body p-3">
                            <div class="fw-bold text-danger small">PENGELUARAN</div>
                            <div class="fw-bold text-danger fs-4 my-1">Rp {{ number_format($pengeluaran_bulan, 0, ',', '.') }}</div>
                            <div class="text-muted small">{{ $nama_bulan }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penjualan 7 Hari & Status Kasir -->
            <div class="row g-3 mb-3">
                <div class="col-7">
                    <div class="card rounded-4 h-100 shadow-sm">
                        <div class="card-body p-3">
                            <div class="fw-bold text-info small mb-2">PENJUALAN 7 HARI</div>
                            <div class="d-flex align-items-end gap-1" style="height: 90px;">
                                @foreach($mingguan as $h)
                                    <div class="flex-fill text-center d-flex flex-column justify-content-end h-100">
                                        <div class="bg-info rounded-top" title="Rp {{ number_format($h->total, 0, ',', '.') }}"
                                             style="height: {{ $h->total > 0 ? max(($h->total / $maks_mingguan) * 65, 4) : 1 }}px;"></div>
                                        <div class="text-muted" style="font-size:.6rem">{{ $h->label }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-5">
                    <div class="card rounded-4 h-100 shadow-sm">
                        <div class="card-body p-3">
                            <div class="fw-bold text-info small mb-2">STATUS KASIR</div>
                            @forelse($status_kasir as $k)
                                <div class="d-flex justify-content-between align-items-center small mb-1">
                                    <span>{{ $k->nama_lengkap }}</span>
                                    <span class="badge {{ $k->sesi_aktif > 0 ? 'bg-success' : 'bg-secondary' }}">{{ $k->sesi_aktif > 0 ? 'Online' : 'Offline' }}</span>
                                </div>
                            @empty
                                <div class="text-muted small">Belum ada kasir aktif.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu Akses Cepat -->
            <div class="card rounded-4 flex-grow-1 shadow-sm">
                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="fw-bold text-info small">AKSES CEPAT</div>
                        <div class="text-info fw-semibold small">Kasir & Kelola Produk</div>
                    </div>
                    <div class="d-flex flex-column gap-2 mt-3">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary text-white fw-bold rounded-3 w-100">
                            Buka Transaksi <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-info fw-bold rounded-3 w-100">
                            <i class="bi bi-box-seam"></i> Daftar Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: RIWAYAT PENJUALAN -->
        <div class="col-12 col-lg-5 d-flex flex-column">
            <div class="bg-secondary-subtle rounded-4 p-3 p-lg-4 flex-grow-1 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-info mb-0">Riwayat Penjualan</h5>
                    <span class="badge bg-info text-white rounded-pill">Hari Ini</span>
                </div>

                <div class="overflow-y-auto pe-1 flex-grow-1" style="max-height: 360px;">
                    @forelse ($riwayat as $r)
                        <div class="bg-white rounded-3 p-3 mb-2 shadow-sm d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold text-dark small">{{ $r->no_nota }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    {{ date('H:i', strtotime($r->tanggal_transaksi)) }} WIB &bull; {{ $r->kasir ?? 'Kasir' }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="fw-bold text-info">Rp {{ number_format($r->total_harga, 0, ',', '.') }}</div>
                                <a href="{{ route('transaksi.nota', $r->id_transaksi) }}" target="_blank" class="text-secondary" title="Cetak nota"><i class="bi bi-printer"></i></a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5 small">
                            Belum ada transaksi penjualan hari ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>