<!DOCTYPE html>
<html>
<head>
    <title>Struk_{{ $transaksi->id }}</title>
    <style>
        @page { size: 80mm 200mm; margin: 0; }
        body { font-family: 'Courier New', Courier, monospace; width: 70mm; margin: 5mm auto; font-size: 12px; }
        .text-center { text-align: center; }
        .line { border-bottom: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        .footer { margin-top: 20px; font-size: 10px; }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <h3 style="margin-bottom: 5px;">NAYY LAUNDRY</h3>
        <p style="margin-top: 0;">Perdagangan, Simalungun</p>
        <div class="line"></div>
    </div>

    <table>
        <tr><td>No. Transaksi</td><td>: #{{ $transaksi->id }}</td></tr>
        <tr><td>Tanggal</td><td>: {{ $transaksi->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Customer</td><td>: {{ $transaksi->nama_customer }}</td></tr>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td colspan="2">{{ $transaksi->layanan_cucian }}</td>
        </tr>
        <tr>
            <td>{{ $transaksi->kuantitas }} Kg/Unit x @Rp {{ number_format($transaksi->harga / $transaksi->kuantitas, 0, ',', '.') }}</td>
            <td style="text-align: right;">Rp {{ number_format($transaksi->harga, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td><strong>TOTAL</strong></td>
            <td style="text-align: right;"><strong>Rp {{ number_format($transaksi->harga, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Status</td>
            <td style="text-align: right;">{{ strtoupper($transaksi->status) }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="text-center footer">
        <p>Terima kasih telah mempercayakan<br>pakaian Anda kepada kami!</p>
        <p>-- Cuci Bersih, Hati Senang --</p>
    </div>
</body>
</html>