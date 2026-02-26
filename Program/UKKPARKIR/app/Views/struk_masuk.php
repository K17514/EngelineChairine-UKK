<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Masuk - UKK Parkir</title>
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
        .footer {
            text-align: center;
            border-top: 2px dashed #333;
            padding-top: 10px;
            margin-top: 20px;
            font-size: 12px;
        }
        .print-btn {
            text-align: center;
            margin: 20px 0;
        }
        .print-btn button {
            background: #64BDB9;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .print-btn button:hover {
            background: #549e9a;
        }
        @media print {
            body {
                padding: 0;
                background-color: white;
            }
            .struk-container {
                box-shadow: none;
                border: 1px solid #333;
                margin: 0;
                max-width: 100%;
            }
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <div class="header">
            <h2>STRUK PARKIR MASUK</h2>
            <p>ONE BATAM MALL PARKIR</p>
            <p>Jl. Lubuk Baja, Batam</p>
        </div>
        
        <div class="content">
            <div class="row">
                <span class="label">No. Tiket:</span>
                <span class="value"><?= $transaksi['id_parkir'] ?></span>
            </div>
            <div class="row">
                <span class="label">Tanggal:</span>
                <span class="value"><?= date('d/m/Y', strtotime($transaksi['waktu_masuk'])) ?></span>
            </div>
            <div class="row">
                <span class="label">Waktu Masuk:</span>
                <span class="value"><?= date('H:i:s', strtotime($transaksi['waktu_masuk'])) ?></span>
            </div>
            <div class="row">
                <span class="label">Plat Nomor:</span>
                <span class="value"><?= strtoupper($transaksi['plat_nomor']) ?></span>
            </div>
            <div class="row">
                <span class="label">Jenis Kendaraan:</span>
                <span class="value"><?= ucfirst($transaksi['jenis_kendaraan']) ?></span>
            </div>
            <div class="row">
                <span class="label">Pemilik:</span>
                <span class="value"><?= $transaksi['pemilik'] ?></span>
            </div>
            <div class="row">
                <span class="label">Area Parkir:</span>
                <span class="value"><?= $transaksi['nama_area'] ?></span>
            </div>
            <div class="row">
                <span class="label">Tarif:</span>
                <span class="value">Rp <?= number_format($transaksi['tarif_per_jam'], 0, ',', '.') ?>/jam</span>
            </div>
            <div class="row">
                <span class="label">Petugas:</span>
                <span class="value"><?= $transaksi['nama_petugas'] ?? '-' ?></span>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>PERHATIAN:</strong></p>
            <p>Simpan tiket ini dengan baik</p>
            <p>Hilang tiket dikenakan biaya maksimal</p>
            <p>Terima kasih atas kunjungan Anda</p>
            <br>
            <p><?= date('d/m/Y H:i:s') ?></p>
        </div>
    </div>
    
    <div class="print-btn">
        <button onclick="window.print()">
            <i class="fas fa-print"></i> Cetak Struk
        </button>
    </div>
    
    <script>
        // Auto print saat halaman dimuat
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
        
        // Tutup window setelah print
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>
