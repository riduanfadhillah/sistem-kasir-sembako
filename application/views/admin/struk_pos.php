<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk POS #<?= $order['id_pesanan'] ?></title>
    <style>
        /* Gaya khusus untuk Struk Printer Thermal (58mm) */
        @page {
            margin: 0;
            size: 58mm auto; /* Atau 80mm tergantung printer */
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 5mm; /* Sedikit padding agar tidak mepet potong */
            width: 48mm; /* Sesuaikan dengan margin */
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        
        .store-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .store-address {
            font-size: 10px;
            margin-bottom: 10px;
        }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        .divider-solid {
            border-top: 1px solid #000;
            margin: 5px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        td {
            padding: 2px 0;
            vertical-align: top;
        }
        
        .item-name {
            display: block;
            margin-bottom: 2px;
        }

        .footer-text {
            font-size: 10px;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="text-center">
        <div class="store-name">SEMBAKOO</div>
        <div class="store-address">
            Jl. Raya Sembako No. 123<br>
            Telp: 0812-3456-7890
        </div>
    </div>

    <div class="divider"></div>

    <table style="font-size: 10px;">
        <tr>
            <td class="text-left">No: #<?= $order['id_pesanan'] ?></td>
            <td class="text-right"><?= date('d/m/Y H:i', strtotime($order['tanggal_pesanan'])) ?></td>
        </tr>
        <tr>
            <td class="text-left">Kasir: Admin</td>
            <td class="text-right">Plg: <?= $order['nama_pelanggan'] ?></td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        <?php foreach($details as $d): ?>
        <tr>
            <td colspan="3"><span class="item-name"><?= $d['nama_produk'] ?></span></td>
        </tr>
        <tr>
            <td class="text-left" style="width: 25%;"><?= $d['jumlah'] ?>x</td>
            <td class="text-left" style="width: 35%;"><?= number_format($d['harga'], 0, ',', '.') ?></td>
            <td class="text-right" style="width: 40%;"><?= number_format($d['subtotal'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="divider-solid"></div>

    <table>
        <tr>
            <td class="text-left bold">Total</td>
            <td class="text-right bold">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td class="text-left">Metode</td>
            <td class="text-right"><?= strtoupper($order['metode_pembayaran']) ?></td>
        </tr>
        <?php if($order['metode_pembayaran'] === 'Hutang'): ?>
        <tr>
            <td class="text-left text-right" colspan="2" style="font-size:9px; padding-top:5px;">
                * Transaksi tercatat sebagai Hutang/Kasbon. Sisa Hutang: Rp <?= number_format($hutang['sisa_hutang'], 0, ',', '.') ?>
            </td>
        </tr>
        <?php else: ?>
            <?php if($pembayaran): ?>
            <tr>
                <td class="text-left">Bayar</td>
                <td class="text-right">Rp <?= number_format($pembayaran['jumlah_bayar'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td class="text-left">Kembali</td>
                <td class="text-right">Rp <?= number_format($pembayaran['jumlah_bayar'] - $order['total_harga'], 0, ',', '.') ?></td>
            </tr>
            <?php endif; ?>
        <?php endif; ?>
    </table>

    <div class="divider"></div>

    <div class="footer-text">
        Terima kasih atas kunjungan Anda.<br>
        Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.
    </div>

</body>
</html>
