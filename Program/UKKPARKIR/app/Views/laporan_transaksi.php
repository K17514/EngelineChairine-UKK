<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Laporan Transaksi Parkir</h3>

        <!-- Filter Form -->
        <form action="<?= base_url('/transaksi/laporan') ?>" method="GET" class="mb-4">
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
                <option value="masuk" <?= (isset($status) && $status == 'masuk') ? 'selected' : '' ?>>Masuk</option>
                <option value="keluar" <?= (isset($status) && $status == 'keluar') ? 'selected' : '' ?>>Keluar</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">&nbsp;</label><br>
              <button type="submit" class="btn" style="background-color: #64BDB9; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600;">Filter</button>
              <a href="<?= base_url('/transaksi/laporan') ?>" class="btn" style="background-color: #8F7A6E; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none;">Reset</a>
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
                  <h5 class="card-title">Transaksi Masuk</h5>
                  <h3 class="text-warning"><?= $summary['transaksi_masuk'] ?></h3>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card" style="border: 1px solid #8F7A6E;">
                <div class="card-body text-center">
                  <h5 class="card-title">Transaksi Keluar</h5>
                  <h3 class="text-success"><?= $summary['transaksi_keluar'] ?></h3>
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
          <table id="tableLaporan" class="table table-hover" style="background-color: #ffffff; border-radius: 10px; overflow: hidden;">
            <thead style="background-color:#64BDB9; color:#ffffff;">
              <tr>
                <th>ID</th>
                <th>Plat Nomor</th>
                <th>Jenis Kendaraan</th>
                <th>Pemilik</th>
                <th>Area Parkir</th>
                <th>Waktu Masuk</th>
                <th>Waktu Keluar</th>
                <th>Durasi</th>
                <th>Biaya</th>
                <th>Status</th>
                <th>Petugas</th>
              </tr>
            </thead>
            <tbody>
              <?php if (isset($transaksi) && $transaksi): ?>
                <?php foreach ($transaksi as $t): ?>
                  <tr style="background-color: white;" onmouseover="this.style.backgroundColor='darkwhite';" onmouseout="this.style.backgroundColor='white';">
                    <td><?= $t['id_parkir'] ?></td>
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
                      <span class="badge bg-<?= ($t['status'] == 'aktif') ? 'warning' : 'success' ?>">
                        <?= ucfirst($t['status']) ?>
                      </span>
                    </td>
                    <td><?= $t['nama_petugas'] ?? '-' ?></td>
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

        <!-- Export Buttons -->
        <?php if (isset($transaksi) && $transaksi): ?>
          <div class="mt-3">
            <a href="<?= base_url('transaksi/export/pdf?' . http_build_query($_GET)) ?>" class="btn btn-danger">
              <i class="fa fa-file-pdf"></i> Export PDF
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
    $('#tableLaporan').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50, 100],
        ordering: true,
        searching: true,
        info: true,
        language: {
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Tidak ditemukan data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data tersedia",
            search: "Cari:",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Berikutnya",
                previous: "Sebelumnya"
            }
        }
    });
});
</script>
