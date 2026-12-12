<!doctype html>
<html lang="id">
<body style="font-family: Arial, sans-serif; background:#f1f3f5; margin:0; padding:20px; color:#212529;">
<div style="max-width:480px; margin:0 auto; background:#ffffff; border-radius:8px; padding:20px;">
    <div style="text-align:center; margin-bottom:12px;">
        <div style="font-size:18px; font-weight:bold; color:#0dcaf0;">TOKO USAHA BARU</div>
        <div style="font-size:12px; color:#6c757d;">Sembako &amp; Perlengkapan Pertanian<br>Jl. Parit Tengkorak No. 7</div>
    </div>
    <p style="font-size:14px;">Terima kasih telah berbelanja. Berikut nota pembelian Anda.</p>

    <table style="width:100%; font-size:13px; margin-bottom:8px;">
        <tr><td>No. Nota</td><td style="text-align:right;"><b>{{ $trx->no_nota }}</b></td></tr>
        <tr><td>Tanggal</td><td style="text-align:right;">{{ date('d/m/Y H:i', strtotime($trx->tanggal_transaksi)) }}</td></tr>
        <tr><td>Kasir</td><td style="text-align:right;">{{ $trx->kasir ?? '-' }}</td></tr>
    </table>

    <table style="width:100%; font-size:13px; border-collapse:collapse;">
        <tr style="border-bottom:1px solid #dee2e6; color:#6c757d; font-size:12px;">
            <td style="padding:4px 0;">Barang</td><td style="text-align:right;">Jumlah</td><td style="text-align:right;">Subtotal</td>
        </tr>
        @foreach($detail as $d)
            <tr style="border-bottom:1px solid #f1f3f5;">
                <td style="padding:6px 0;">{{ $d->nama_barang }}<br><span style="font-size:11px; color:#6c757d;">@ Rp {{ number_format($d->harga_saat_transaksi, 0, ',', '.') }}</span></td>
                <td style="text-align:right;">{{ $d->jumlah }} {{ $d->satuan }}</td>
                <td style="text-align:right;">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <table style="width:100%; font-size:14px; margin-top:10px;">
        <tr><td><b>Total</b></td><td style="text-align:right;"><b>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</b></td></tr>
        <tr><td>Tunai</td><td style="text-align:right;">Rp {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}</td></tr>
        <tr><td>Kembalian</td><td style="text-align:right;">Rp {{ number_format($trx->kembalian, 0, ',', '.') }}</td></tr>
    </table>

    <p style="font-size:12px; color:#6c757d; text-align:center; margin-top:16px;">Email ini dikirim otomatis. Simpan sebagai bukti transaksi.</p>
</div>
</body>
</html>
