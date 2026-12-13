<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Toko Usaha Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .nav-scroll { overflow-x: auto; white-space: nowrap; flex-wrap: nowrap; padding-bottom: .25rem; }
        .nav-scroll .nav-link { font-size: .85rem; padding: .35rem .8rem; }
        table[data-sortable] thead th[data-sort] { cursor: pointer; user-select: none; white-space: nowrap; }
        table[data-sortable] thead th[data-sort]:hover { color: var(--bs-info-text-emphasis); background-color: var(--bs-info-bg-subtle); }
        table[data-sortable] thead th .sort-indicator { display: inline-block; margin-left: .25rem; opacity: .55; }
        table[data-sortable] thead th[aria-sort="ascending"] .sort-indicator,
        table[data-sortable] thead th[aria-sort="descending"] .sort-indicator { opacity: 1; color: var(--bs-info-text-emphasis); }
    </style>
</head>
<body class="bg-light">
@php
    $admin   = \App\Models\SesiLogin::adalahAdmin();
    $kembali = $admin ? route('dashboard.admin') : route('dashboard.kasir');
@endphp

<div class="container my-lg-4 bg-white p-3 p-lg-4 rounded-lg-4 shadow-sm min-vh-100">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3 gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ $kembali }}" class="btn btn-outline-secondary rounded-3" title="Kembali ke Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="mb-0 fw-bold text-info">@yield('judul')</h4>
                <small class="text-muted">@yield('subjudul', \App\Models\SesiLogin::nama())</small>
            </div>
        </div>
        <div class="d-flex gap-2">@yield('aksi')</div>
    </div>

    <!-- MENU ADMIN -->
    @if($admin)
        <ul class="nav nav-pills nav-scroll mb-3">
            @php
                $menu = [
                    ['barang.*', 'barang.index', 'Barang', 'bi-box-seam'],
                    ['harga.*', 'harga.index', 'Harga Jual', 'bi-tag'],
                    ['distributor.*', 'distributor.index', 'Distributor', 'bi-truck'],
                    ['barang-masuk.*', 'barang-masuk.index', 'Barang Masuk', 'bi-box-arrow-in-down'],
                    ['stok.menipis', 'stok.menipis', 'Stok Menipis', 'bi-exclamation-triangle'],
                    ['stok.pesan', 'stok.pesan', 'Perlu Dipesan', 'bi-cart-plus'],
                    ['stok.penyesuaian*', 'stok.penyesuaian', 'Penyesuaian Stok', 'bi-clipboard-check'],
                    ['laporan.penjualan', 'laporan.penjualan', 'Lap. Penjualan', 'bi-graph-up'],
                    ['laporan.pengeluaran', 'laporan.pengeluaran', 'Lap. Pengeluaran', 'bi-receipt'],
                    ['jurnal.*', 'jurnal.index', 'Jurnal Umum', 'bi-journal-text'],
                    ['pengguna.*', 'pengguna.index', 'Pengguna', 'bi-people'],
                ];
            @endphp
            @foreach($menu as [$pola, $rute, $label, $ikon])
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs($pola) ? 'active bg-info text-white' : 'text-info' }}" href="{{ route($rute) }}">
                        <i class="bi {{ $ikon }}"></i> {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning py-2 small">{{ session('warning') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger py-2 small">
            <div class="fw-bold mb-1">Data belum valid:</div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('isi')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Klik judul kolom untuk mengurutkan baris tabel (tanpa reload halaman).
    document.addEventListener('click', function (event) {
        const header = event.target.closest('table[data-sortable] thead th[data-sort]');
        if (!header) return;

        const table = header.closest('table');
        const tbody = table.querySelector('tbody');
        if (!tbody) return;

        const columnIndex = Array.from(header.parentElement.children).indexOf(header);
        const currentDirection = header.getAttribute('aria-sort');
        const direction = currentDirection === 'ascending' ? 'descending' : 'ascending';
        const type = header.dataset.sort || 'text';
        const rows = Array.from(tbody.querySelectorAll('tr')).filter(row => row.children.length > columnIndex);

        const valueFor = row => {
            const cell = row.children[columnIndex];
            return (cell.dataset.sortValue ?? cell.textContent).trim();
        };
        const compare = (a, b) => {
            if (type === 'number') {
                const numberA = Number(a.replace(/[^0-9.-]/g, '')) || 0;
                const numberB = Number(b.replace(/[^0-9.-]/g, '')) || 0;
                return numberA - numberB;
            }
            if (type === 'date') return a.localeCompare(b);
            return a.localeCompare(b, 'id', { numeric: true, sensitivity: 'base' });
        };

        rows.sort((rowA, rowB) => {
            const result = compare(valueFor(rowA), valueFor(rowB));
            return direction === 'ascending' ? result : -result;
        });
        rows.forEach(row => tbody.appendChild(row));

        table.querySelectorAll('thead th[data-sort]').forEach(th => {
            th.removeAttribute('aria-sort');
            const icon = th.querySelector('.sort-indicator');
            if (icon) icon.className = 'bi bi-arrow-down-up sort-indicator';
        });
        header.setAttribute('aria-sort', direction);
        const indicator = header.querySelector('.sort-indicator');
        if (indicator) indicator.className = direction === 'ascending'
            ? 'bi bi-sort-up sort-indicator'
            : 'bi bi-sort-down sort-indicator';
    });
</script>
@stack('skrip')
</body>
</html>
