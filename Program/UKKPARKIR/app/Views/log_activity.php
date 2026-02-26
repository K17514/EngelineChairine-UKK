<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color:#E0DBD8;">
    <div class="container">
        <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
            <div class="custom-block d-flex flex-column" style="background-color:#FAF5F1; border-radius:16px; box-shadow:0 4px 10px rgba(0,0,0,0.1); padding: 2rem;">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 style="color: #292F36; font-weight: bold;">Activity Logs</h3>
                    <p class="text-subtitle text-muted mb-0">Riwayat aktivitas pengguna sistem</p>
                </div>

                <?php if (empty($logs)): ?>
                    <div class="alert alert-info" style="background-color: #E8F4F8; border: 1px solid #B8D4E3; color: #2C5282; border-radius: 8px;">
                        <i class="bi bi-info-circle"></i> Tidak ada data aktivitas yang ditemukan.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover" id="dataTable" width="100%" cellspacing="0" style="background-color: white; border-radius: 8px; overflow: hidden;">
                            <thead style="background-color: #8F7A6E; color: white;">
                                <tr>
                                    <th>Tanggal & Waktu</th>
                                    <th>Username</th>
                                    <th>Level</th>
                                    <th>Aktivitas</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td><?= date('d M Y H:i:s', strtotime($log->happens_at)) ?></td>
                                        <td><?= esc($log->username) ?></td>
                                        <td>
                                            <span class="badge" style="
                                                <?php 
                                                switch($log->nama_level) {
                                                    case 'Admin': echo 'background-color:#64BDB9;color:white;'; break;
                                                    case 'Guru': echo 'background-color:#8F7A6E;color:white;'; break;
                                                    case 'Siswa': echo 'background-color:#6B8E7F;color:white;'; break;
                                                    default: echo 'background-color:#E0DBD8;color:#292F36;';
                                                }
                                                ?>
                                                padding:6px 10px;border-radius:6px;">
                                                <?= esc($log->nama_level) ?>
                                            </span>
                                        </td>
                                        <td><?= esc($log->what_happen) ?></td>
                                        <td>
                                            <code><?= esc($log->ip_address) ?></code>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<!-- DataTables Bootstrap (jika pakai bootstrap) -->
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        responsive: true,
        ordering: true,
        paging: true,
        pageLength: 10,
        lengthChange: false,
        searching: false,
        info: false,
        dom: 'rtp',
        order: [[0, 'desc']],
        language: {
            paginate: {
                next: "Selanjutnya",
                previous: "Sebelumnya"
            },
            zeroRecords: "Tidak ada data yang ditemukan"
        }
    });
});
</script>