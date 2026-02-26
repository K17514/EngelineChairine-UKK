<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color:#E0DBD8;">
    <div class="container">
        <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
            <div class="custom-block d-flex flex-column" style="background-color:#FAF5F1; border-radius:16px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 style="color: #292F36; font-weight: bold;">Laporan Pengaduan</h3>
                    <div>
                        <a href="<?= base_url('/laporan/export-pdf') ?>?tanggal_awal=<?= $tanggal_awal ?>&tanggal_akhir=<?= $tanggal_akhir ?><?php if ($id_rombel_filter): ?>&id_rombel=<?= $id_rombel_filter ?><?php endif; ?>" class="btn btn-danger me-2">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </a>
                        <a href="<?= base_url('/laporan/export-excel') ?>?tanggal_awal=<?= $tanggal_awal ?>&tanggal_akhir=<?= $tanggal_akhir ?><?php if ($id_rombel_filter): ?>&id_rombel=<?= $id_rombel_filter ?><?php endif; ?>" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                    </div>
                </div>

                <!-- Date Range Filter -->
                <div class="card mb-4" style="background-color: #ffffff; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <div class="card-body">
                        <form method="GET" action="<?= base_url('/laporan') ?>">
                            <div class="row align-items-end">
                                <div class="col-md-3">
                                    <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                                    <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" value="<?= $tanggal_awal ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                                    <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" value="<?= $tanggal_akhir ?>" required>
                                </div>
                                <?php if ($can_approve || $has_all): ?>
                                <div class="col-md-3">
                                    <label for="id_rombel" class="form-label">Filter Rombel</label>
                                    <select class="form-select" id="id_rombel" name="id_rombel">
                                        <option value="">Semua Rombel</option>
                                        <?php foreach ($rombelList as $rombel): ?>
                                            <option value="<?= $rombel['id_rombel'] ?>" <?= ($id_rombel_filter == $rombel['id_rombel']) ? 'selected' : '' ?>>
                                                <?= $rombel['nama_kelas'] ?> <?= $rombel['nama_jurusan'] ?> <?= $rombel['nama_rombel'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <?php endif; ?>
                                <div class="col-md-<?php echo ($can_approve || $has_all) ? '3' : '6'; ?>">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    <a href="<?= base_url('/laporan') ?>" class="btn btn-secondary">
                                        <i class="fas fa-redo"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card" style="background-color: #ffffff; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            <div class="card-body text-center">
                                <h5 class="card-title" style="color: #64BDB9;">Total Pengaduan</h5>
                                <h2 class="text-primary"><?= $totalPengaduan ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card" style="background-color: #ffffff; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            <div class="card-body">
                                <h5 class="card-title" style="color: #64BDB9;">Statistik Bulanan</h5>
                                <div class="row">
                                    <?php if (!empty($monthlyStats)): ?>
                                        <?php $count = 0; foreach ($monthlyStats as $month => $total): ?>
                                            <?php if ($count >= 6) break; ?>
                                            <div class="col-md-4 mb-2">
                                                <small class="text-muted"><?= date('F Y', strtotime($month . '-01')) ?></small>
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" 
                                                         style="width: <?= min(100, ($total / max($monthlyStats)) * 100) ?>%; background-color: #64BDB9;"
                                                         aria-valuenow="<?= $total ?>" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="<?= max($monthlyStats) ?>">
                                                        <?= $total ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php $count++; endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted">Belum ada data pengaduan</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pengaduan Table -->
                <div class="table-responsive">
                    <table id="laporanTable" class="table table-hover datatable" style="background-color: #ffffff; border-radius: 10px; overflow: hidden;">
                        <thead style="background-color:#64BDB9; color:#ffffff;">
                            <tr>
                                <th>No</th>
                                <th>Nama Pelapor</th>
                                <th>Judul</th>
                                <th>Lokasi</th> 
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ms = 1;
                            foreach ($pengaduan as $value) {
                            ?>
                                <tr style="background-color: white;" onmouseover="this.style.backgroundColor='darkwhite'; this.style.color='black';" onmouseout="this.style.backgroundColor='white'; this.style.color='';">
                                    <td><?= $ms++ ?></td>
                                    <td>
                                        <?php if ($value->anonim == '1'): ?>
                                            <span class="text-muted">Anonymous</span>
                                        <?php else: ?>
                                            <?= $value->nama_siswa ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $value->judul ?></td>
                                    <td><?= $value->lokasi ?></td>
                                    <td><?= date('d-m-Y', strtotime($value->tanggal)) ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            if ($value->status == 'diajukan') echo 'warning';
                                            elseif ($value->status == 'disetujui') echo 'info';
                                            elseif ($value->status == 'ditindak') echo 'primary';
                                            elseif ($value->status == 'ditutup') echo 'success';
                                            else echo 'secondary';
                                        ?>">
                                            <?= ucfirst($value->status) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <?php if (empty($pengaduan)): ?>
                    <div class="text-center py-4">
                        <p class="text-muted">Belum ada data pengaduan.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    $('#laporanTable').DataTable({
        "pageLength": 25,
        "order": [[4, "desc"]],
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        }
    });
});
</script>
