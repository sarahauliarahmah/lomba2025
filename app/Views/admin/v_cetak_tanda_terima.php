<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cetak Tanda Terima - <?= $p['nama'] ?></title>
    <style>
        @page { size: 330mm 215mm landscape; margin: 10mm; }
        body { font-family: 'Courier New', Courier, monospace; color: #000; }
        .box { border: 2px solid #000; padding: 20px; height: 170mm; position: relative; }
        .header { text-align: center; border-bottom: 2px dashed #000; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table td { padding: 8px; vertical-align: top; font-size: 18px; }
        .qr-code { position: absolute; right: 40px; top: 100px; text-align: center; }
        .footer-sig { margin-top: 50px; display: flex; justify-content: space-between; }
        .signature { text-align: center; width: 250px; }
        .line { margin-top: 60px; border-bottom: 1px solid #000; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="background: #f8f9fa; padding: 10px; text-align: center;">
        <button onclick="window.print()">Klik Cetak</button>
    </div>

    <div class="box">
        <div class="header">
            <h2 style="margin: 0;">KOYE PARCEL MEDAN</h2>
            <h3 style="margin: 5px 0;">TANDA TERIMA PENGIRIMAN</h3>
        </div>

        <table>
            <tr>
                <td width="200">NAMA PENERIMA</td>
                <td width="20">:</td>
                <td style="font-weight: bold;"><?= strtoupper($p['nama']) ?></td>
            </tr>
            <tr>
                <td>ALAMAT LENGKAP</td>
                <td>:</td>
                <td style="font-size: 16px;"><?= $p['alamat'] ?></td>
            </tr>
            <tr>
                <td>WHATSAPP</td>
                <td>:</td>
                <td><?= $p['whatsapp'] ?></td>
            </tr>
            <tr>
                <td>KODE PARCEL</td>
                <td>:</td>
                <td><?= $p['parcel_id'] ?></td>
            </tr>
            <tr>
                <td>TOTAL BAYAR</td>
                <td>:</td>
                <td style="font-weight: bold;">IDR <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
            </tr>
        </table>

        <div class="qr-code">
            <img src="<?= $qr_url ?>" alt="QR Gmaps">
            <br><small>Scan Titik Gmaps</small>
        </div>

        <div class="footer-sig">
            <div class="signature">
                Hormat Kami,<br><br><br>
                ( Koye Parcel )
            </div>
            <div class="signature">
                Penerima,<br><br><br>
                ( ........................ )
            </div>
        </div>
    </div>
</body>
</html>