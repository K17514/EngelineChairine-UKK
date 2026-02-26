<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #000; }
        th { background: #eee; }
        th, td { padding: 5px; text-align: center; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Laporan Transaksi Parkir</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Plat</th>
            <th>Jenis</th>
            <th>Area</th>
            <th>Masuk</th>
            <th>Keluar</th>
            <th>Durasi</th>
            <th>Biaya</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($transaksi as $t): ?>
        <tr>
            <td><?= $t['id_parkir'] ?></td>
            <td><?= $t['plat_nomor'] ?></td>
            <td><?= ucfirst($t['jenis_kendaraan']) ?></td>
            <td><?= $t['nama_area'] ?></td>
            <td><?= $t['waktu_masuk'] ?></td>
            <td><?= $t['waktu_keluar'] ?? '-' ?></td>
            <td><?= $t['durasi_jam'] ?? '-' ?></td>
            <td><?= $t['biaya_total'] ?? '-' ?></td>
            <td><?= ucfirst($t['status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>