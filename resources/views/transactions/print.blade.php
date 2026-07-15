<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk_{{ $invoiceCode }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 75mm; margin: 0 auto; padding: 5px; color: #000; font-size: 12px; }
        .text-center { text-align: center; }
        .header { border-bottom: 1px dashed #000; padding-bottom: 8px; margin-bottom: 10px; }
        .item-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .total-section { border-top: 1px dashed #000; padding-top: 5px; }
        .footer { margin-top: 20px; border-top: 1px dashed #000; padding-top: 10px; font-size: 10px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="header text-center">
        <h3 style="margin:0">SRC LUBUK JAYA</h3>
        <p style="margin:2px 0; font-size:10px">Bandung, Jawa Barat</p>
        <p style="margin:2px 0; font-size:10px">{{ date('d/m/Y H:i', strtotime($transactionInfo->date)) }}</p>
        <p style="margin:2px 0; font-size:10px">Inv: {{ $invoiceCode }}</p>
    </div>

    <table class="item-table">
        @foreach($transactions as $t)
        <tr>
            <td colspan="2" style="padding-top: 5px;">{{ strtoupper($t->product->name) }}</td>
        </tr>
        <tr>
            <td>{{ $t->qty }} x {{ number_format($t->price) }}</td>
            <td style="text-align: right;">{{ number_format($t->total) }}</td>
        </tr>
        @endforeach
    </table>

    <div class="total-section">
        <table style="width:100%; font-weight:bold;">
            <tr>
                <td>TOTAL</td>
                <td style="text-align:right;">Rp {{ number_format($totalBelanja) }}</td>
            </tr>
            <tr style="font-size: 10px; font-weight: normal;">
                <td>METODE BAYAR</td>
                <td style="text-align:right;">{{ strtoupper($transactionInfo->payment_method) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer text-center">
        <p>Terima Kasih Atas Kunjungan Anda</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
    </div>

    <div class="no-print text-center" style="margin-top:20px;">
        <button onclick="window.print()" style="padding:10px 20px; background:#22c55e; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:bold;">Cetak</button>
        <button onclick="window.location.href='/transactions'" style="padding:10px 20px; background:#64748b; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:bold;">Kembali</button>
    </div>

    <script>
        window.onload = function() { window.print(); }
        window.onafterprint = function() { window.location.href = "/transactions"; }
    </script>
</body>
</html>
