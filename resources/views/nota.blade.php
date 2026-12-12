<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota {{ $trx->no_nota }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: "Courier New", monospace; background: #f1f3f5; margin: 0; padding: 16px; color: #000; }
        .nota { width: 72mm; max-width: 100%; box-sizing: border-box; margin: 0 auto; background: #fff; padding: 3mm; font-size: 10px; overflow-wrap: anywhere; }
        .tengah { text-align: center; }
        .garis { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 1px 0; }
        .kanan { text-align: right; }
        .aksi { width: 300px; max-width: 100%; margin: 0 auto 12px; display: flex; gap: 8px; font-family: sans-serif; }
        .aksi a, .aksi button { flex: 1; padding: 8px; border: 1px solid #0dcaf0; background: #0dcaf0; color: #fff; text-align: center; text-decoration: none; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 14px; }
        .email { width: 300px; max-width: 100%; margin: 0 auto 12px; font-family: sans-serif; font-size: 13px; }
        .email input { width: 100%; box-sizing: border-box; padding: 8px; border: 1px solid #adb5bd; border-radius: 8px; margin-bottom: 6px; }
        .email button { width: 100%; padding: 8px; border: 1px solid #198754; background: #198754; color: #fff; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .pesan { padding: 8px; border-radius: 8px; margin-bottom: 6px; }
        .pesan.ok { background: #d1e7dd; color: #0f5132; } .pesan.gagal { background: #fff3cd; color: #664d03; }
        .aksi a { background: #fff; color: #333; border-color: #adb5bd; }
        @page { size: 80mm auto; margin: 0; }
        @media print {
            html, body { width: 80mm; margin: 0 !important; padding: 0 !important; background: #fff; }
            .aksi, .email { display: none !important; }
            .nota { width: 72mm; max-width: none; margin: 0; padding: 3mm; font-size: 9.5px; }
            table { width: 100%; table-layout: fixed; }
            tr, td { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
@php $kembali = \App\Models\SesiLogin::adalahAdmin() ? route('dashboard.admin') : route('dashboard.kasir'); @endphp
<div class="aksi">
    <a href="{{ $kembali }}"><i class="bi bi-arrow-left"></i> Kembali</a>
    <button onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
</div>

<div class="email">
    @if(session('success')) <div class="pesan ok">{{ session('success') }}</div> @endif
    @if(session('email_ok')) <div class="pesan ok">{{ session('email_ok') }}</div> @endif
    @if(session('email_gagal')) <div class="pesan gagal">{{ session('email_gagal') }}</div> @endif
    @if($errors->any()) <div class="pesan gagal">{{ $errors->first() }}</div> @endif
    <form method="POST" action="{{ route('transaksi.nota.email', $trx->id_transaksi) }}">
        @csrf
        <input type="email" name="email_pelanggan" placeholder="Email pelanggan (opsional)" maxlength="100" required value="{{ old('email_pelanggan') }}">
        <button type="submit"><i class="bi bi-envelope"></i> Kirim Nota ke Email</button>
    </form>
</div>

<div class="nota">
    <div class="tengah">
        <b style="font-size:15px">TOKO USAHA BARU</b><br>
        Sembako &amp; Perlengkapan Pertanian<br>
        Jl. Parit Tengkorak No. 7
    </div>
    <div class="garis"></div>
    <table>
        <tr><td>No. Nota</td><td class="kanan">{{ $trx->no_nota }}</td></tr>
        <tr><td>Tanggal</td><td class="kanan">{{ date('d/m/Y H:i', strtotime($trx->tanggal_transaksi)) }}</td></tr>
        <tr><td>Kasir</td><td class="kanan">{{ $trx->kasir ?? '-' }}</td></tr>
    </table>
    <div class="garis"></div>
    <table>
        @foreach($detail as $d)
            <tr><td colspan="2">{{ $d->nama_barang }}</td></tr>
            <tr>
                <td>&nbsp;&nbsp;{{ $d->jumlah }} {{ $d->satuan }} x {{ number_format($d->harga_saat_transaksi, 0, ',', '.') }}</td>
                <td class="kanan">{{ number_format($d->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>
    <div class="garis"></div>
    <table>
        <tr><td><b>TOTAL</b></td><td class="kanan"><b>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</b></td></tr>
        <tr><td>Tunai</td><td class="kanan">Rp {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}</td></tr>
        <tr><td>Kembalian</td><td class="kanan">Rp {{ number_format($trx->kembalian, 0, ',', '.') }}</td></tr>
    </table>
    <div class="garis"></div>
    <div class="tengah">Terima kasih atas kunjungan Anda</div>
</div>
</body>
</html>
