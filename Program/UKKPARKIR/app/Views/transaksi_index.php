<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Data Transaksi Parkir</h3>

        <!-- Filter Form -->
        <form action="<?= base_url('/transaksi') ?>" method="GET" class="mb-4">
          <div class="row">
            <div class="col-md-3">
              <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
              <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" value="<?= isset($tanggal_awal) ? $tanggal_awal : date('Y-m-01') ?>">
            </div>
            <div class="col-md-3">
              <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
              <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" value="<?= isset($tanggal_akhir) ? $tanggal_akhir : date('Y-m-d') ?>">
            </div>
            <div class="col-md-3">
              <label for="status" class="form-label">Status</label>
              <select class="form-control" id="status" name="status">
                <option value="">Semua</option>
                <option value="Masuk" <?= (isset($status) && $status == 'masuk') ? 'selected' : '' ?>>Masuk</option>
                <option value="Keluar" <?= (isset($status) && $status == 'keluar') ? 'selected' : '' ?>>Keluar</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">&nbsp;</label><br>
              <button type="submit" class="btn" style="background-color: #64BDB9; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600;">Filter</button>
              <a href="<?= base_url('/transaksi') ?>" class="btn" style="background-color: #8F7A6E; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none;">Reset</a>
            </div>
          </div>
        </form>

        <!-- Summary Cards -->
        <?php if (isset($summary)): ?>
          <div class="row mb-4">
            <div class="col-md-3">
              <div class="card" style="border: 1px solid #8F7A6E;">
                <div class="card-body text-center">
                  <h5 class="card-title">Total Transaksi</h5>
                  <h3 class="text-primary"><?= $summary['total_transaksi'] ?></h3>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card" style="border: 1px solid #8F7A6E;">
                <div class="card-body text-center">
                  <h5 class="card-title">Transaksi Aktif</h5>
                  <h3 class="text-warning"><?= $summary['transaksi_aktif'] ?></h3>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card" style="border: 1px solid #8F7A6E;">
                <div class="card-body text-center">
                  <h5 class="card-title">Transaksi Selesai</h5>
                  <h3 class="text-success"><?= $summary['transaksi_selesai'] ?></h3>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card" style="border: 1px solid #8F7A6E;">
                <div class="card-body text-center">
                  <h5 class="card-title">Total Pendapatan</h5>
                  <h3 class="text-success">Rp <?= number_format($summary['total_pendapatan'], 0, ',', '.') ?></h3>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <!-- Transaksi Table -->
        <div class="table-responsive">
          <table id="tableTransaksi" class="table table-hover" style="background-color: #ffffff; border-radius: 10px; overflow: hidden;">
            <thead style="background-color:#64BDB9; color:#ffffff;">
              <tr>
                <th>No</th>
                <th>Plat Nomor</th>
                <th>Jenis Kendaraan</th>
                <th>Pemilik</th>
                <th>Area Parkir</th>
                <th>Waktu Masuk</th>
                <th>Waktu Keluar</th>
                <th>Durasi</th>
                <th>Biaya</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (isset($transaksi) && $transaksi): ?>
                <?php $i = 0; ?>
                <?php foreach ($transaksi as $t): ?>
                  <tr style="background-color: white;" onmouseover="this.style.backgroundColor='darkwhite';" onmouseout="this.style.backgroundColor='white';">
                    <td><?=++$i?></td>
                    <td><?= $t['plat_nomor'] ?></td>
                    <td><?= ucfirst($t['jenis_kendaraan']) ?></td>
                    <td><?= $t['pemilik'] ?></td>
                    <td><?= $t['nama_area'] ?></td>
                    <td><?= date('H:i, d M Y', strtotime($t['waktu_masuk'])) ?></td>
                    <td>
                      <?php if ($t['waktu_keluar']): ?>
                        <?= date('H:i, d M Y', strtotime($t['waktu_keluar'])) ?>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($t['durasi_jam']): ?>
                        <?= $t['durasi_jam'] ?> jam
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($t['biaya_total']): ?>
                        Rp <?= number_format($t['biaya_total'], 0, ',', '.') ?>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <span class="badge bg-<?= ($t['status'] == 'masuk') ? 'warning' : (($t['status'] == 'keluar') ? 'success' : 'secondary') ?>">
                        <?= ucfirst($t['status']) ?>
                      </span>
                    </td>
                    <td>
                      <?php if ($t['status'] == 'masuk'): ?>
                        <button type="button" class="btn btn-sm btn-primary" onclick="cetakStrukMasuk(<?= $t['id_parkir'] ?>, '<?= htmlspecialchars($t['plat_nomor']) ?>', '<?= htmlspecialchars($t['jenis_kendaraan']) ?>', '<?= htmlspecialchars($t['pemilik']) ?>', '<?= htmlspecialchars($t['nama_area']) ?>', '<?= htmlspecialchars($t['waktu_masuk']) ?>', '<?= htmlspecialchars($t['tarif_per_jam']) ?>', '<?= htmlspecialchars($t['nama_petugas'] ?? '-') ?>')" title="Print Struk Masuk">
                          <i class="fas fa-print"></i> Masuk
                        </button>
                      <?php elseif ($t['status'] == 'keluar'): ?>
                        <a href="<?= base_url('/transaksi/strukKeluar/' . $t['id_parkir']) ?>" class="btn btn-sm btn-success" target="_blank" title="Print Struk Keluar">
                          <i class="fas fa-print"></i> Keluar
                        </a>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="11" class="text-center">Tidak ada data transaksi</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Action Buttons -->
        <?php if (isset($transaksi) && $transaksi): ?>
          <div class="mt-3">
            <a href="<?= base_url('/transaksi/masuk') ?>" class="btn btn-success">
              <i class="fa fa-plus"></i> Transaksi Masuk
            </a>
            <a href="<?= base_url('/transaksi/keluar') ?>" class="btn btn-warning">
              <i class="fa fa-sign-out-alt"></i> Transaksi Keluar
            </a>

          </div>
        <?php endif; ?>

      </div>
    </div>
  </div>
</section>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    $('#tableTransaksi').DataTable({
        "pageLength": 10, // jumlah data per halaman
        "lengthMenu": [5, 10, 25, 50, 100],
        "ordering": true,
        "searching": true,
        "info": true,
        "language": {
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Tidak ditemukan data",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada data tersedia",
            "search": "Cari:",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Berikutnya",
                "previous": "Sebelumnya"
            }
        }
    });
});
</script>
<script>
// Cetak struk masuk function
function cetakStrukMasuk(idParkir, platNomor, jenisKendaraan, pemilik, namaArea, waktuMasuk, tarifPerJam, namaPetugas) {
    // Buka window baru untuk preview struk
    const strukWindow = window.open('', '_blank', 'width=400,height=600');
    strukWindow.document.write(`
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
                        font-family: 'Courier New', monospace; 
                        margin: 0; 
                        padding: 0; 
                        background-color: white; 
                    }
                    .struk-container { 
                        max-width: 400px; 
                        margin: 0 auto; 
                        box-shadow: none; 
                        border: none; 
                        padding: 20px;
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
                        <span class="value">${idParkir}</span>
                    </div>
                    <div class="row">
                        <span class="label">Tanggal:</span>
                        <span class="value">${new Date(waktuMasuk).toLocaleDateString('id-ID')}</span>
                    </div>
                    <div class="row">
                        <span class="label">Waktu Masuk:</span>
                        <span class="value">${new Date(waktuMasuk).toLocaleTimeString('id-ID')}</span>
                    </div>
                    <div class="row">
                        <span class="label">Plat Nomor:</span>
                        <span class="value">${platNomor.toUpperCase()}</span>
                    </div>
                    <div class="row">
                        <span class="label">Jenis Kendaraan:</span>
                        <span class="value">${jenisKendaraan}</span>
                    </div>
                    <div class="row">
                        <span class="label">Pemilik:</span>
                        <span class="value">${pemilik}</span>
                    </div>
                    <div class="row">
                        <span class="label">Area Parkir:</span>
                        <span class="value">${namaArea}</span>
                    </div>
                    <div class="row">
                        <span class="label">Tarif:</span>
                        <span class="value">Rp ${parseInt(tarifPerJam).toLocaleString('id-ID')}/jam</span>
                    </div>
                    <div class="row">
                        <span class="label">Petugas:</span>
                        <span class="value">${namaPetugas}</span>
                    </div>
                </div>
                
                <div class="footer">
                    <p><strong>PERHATIAN:</strong></p>
                    <p>Simpan tiket ini dengan baik</p>
                    <p>Hilang tiket dikenakan biaya maksimal</p>
                    <p>Terima kasih atas kunjungan Anda</p>
                    <br>
                    <p>${new Date().toLocaleString('id-ID')}</p>
                </div>
            </div>
            
            <div class="print-btn">
                <button onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak Struk
                </button>
            </div>
            <script>
                window.onload = function() {
                    window.print();
                    setTimeout(() => window.close(), 1000);
                };
            <\/script>
        </body>
        </html>
    `);
    strukWindow.document.close();
}
</script>
