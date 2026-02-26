<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Parkir - UKK Parkir</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .struk-container {
            max-width: 400px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border: 2px solid #333;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        .content {
            line-height: 1.6;
        }
        .row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-size: 14px;
        }
        .label {
            font-weight: bold;
        }
        .value {
            text-align: right;
        }
        .total {
            border-top: 2px solid #333;
            border-bottom: 2px dashed #333;
            padding: 10px 0;
            margin: 15px 0;
            font-weight: bold;
            font-size: 16px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            border-top: 1px dashed #333;
            padding-top: 10px;
        }
        .btn-container {
            text-align: center;
            margin-top: 20px;
        }
        .btn {
            background-color: #64BDB9;
            color: white;
            border: none;
            padding: 10px 20px;
            margin: 0 5px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #8F7A6E;
        }
        @media print {
            body {
                background-color: white;
                padding: 0;
            }
            .btn-container {
                display: none;
            }
            .struk-container {
                border: none;
                box-shadow: none;
                margin: 0;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <div class="header">
            <h2>STRUK PARKIR</h2>
            <p>UKK PARKIR SYSTEM</p>
            <p>Jl. Contoh No. 123, Kota</p>
            <p>Telp: (021) 123-4567</p>
        </div>
        
        <div class="content">
            <div class="row">
                <span class="label">No. Struk:</span>
                <span class="value"><?= $transaksi['id_parkir'] ?></span>
            </div>
            <div class="row">
                <span class="label">Tanggal:</span>
                <span class="value"><?= date('d/m/Y H:i:s') ?></span>
            </div>
            <div class="row">
                <span class="label">Plat Nomor:</span>
                <span class="value"><?= $transaksi['plat_nomor'] ?></span>
            </div>
            <div class="row">
                <span class="label">Jenis Kendaraan:</span>
                <span class="value"><?= ucfirst($transaksi['jenis_kendaraan']) ?></span>
            </div>
            <div class="row">
                <span class="label">Area Parkir:</span>
                <span class="value"><?= $transaksi['nama_area'] ?></span>
            </div>
            <div class="row">
                <span class="label">Waktu Masuk:</span>
                <span class="value"><?= date('d/m/Y H:i', strtotime($transaksi['waktu_masuk'])) ?></span>
            </div>
            <?php if ($transaksi['waktu_keluar']): ?>
            <div class="row">
                <span class="label">Waktu Keluar:</span>
                <span class="value"><?= date('d/m/Y H:i', strtotime($transaksi['waktu_keluar'])) ?></span>
            </div>
            <div class="row">
                <span class="label">Durasi:</span>
                <span class="value"><?= $transaksi['durasi_jam'] ?> jam</span>
            </div>
            <?php endif; ?>
            
            <?php if ($transaksi['biaya_total']): ?>
            <div class="total">
                <div class="row">
                    <span class="label">TOTAL BAYAR:</span>
                    <span class="value">Rp <?= number_format($transaksi['biaya_total'], 0, ',', '.') ?></span>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="row">
                <span class="label">Petugas:</span>
                <span class="value"><?= $transaksi['nama_petugas'] ?? '-' ?></span>
            </div>
        </div>
        
        <div class="footer">
            <p>Terima kasih atas kunjungan Anda</p>
            <p>** SIMPAN STRUK INI SEBAGAI BUKTI **</p>
        </div>
    </div>
    
    <div class="btn-container">
        <button class="btn" onclick="window.print()">Cetak Struk</button>
        <button class="btn" onclick="window.close()">Tutup</button>
    </div>
</body>
</html>
