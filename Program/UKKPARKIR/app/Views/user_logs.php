<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
    <div class="container">
        <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
            <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 style="color: #292F36; font-weight: bold;">Aktivitas Saya</h3>
                    <p class="text-subtitle text-muted mb-0">Riwayat aktivitas Anda dalam sistem</p>
                </div>

                <?php if (empty($logs)): ?>
                    <div class="alert alert-info" style="background-color: #E8F4F8; border: 1px solid #B8D4E3; color: #2C5282; border-radius: 8px;">
                        <i class="bi bi-info-circle"></i> Tidak ada data aktivitas yang ditemukan.
                    </div>
                <?php else: ?>

                  

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover datatable" style="background-color: #ffffff;">
                            <thead style="background-color:#64BDB9; color:#ffffff;">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal & Waktu</th>
                                    <th>Aktivitas</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $index => $log): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <?= date('d M Y', strtotime($log->happens_at)) ?><br>
                                            <small class="text-muted"><?= date('H:i:s', strtotime($log->happens_at)) ?></small>
                                        </td>
                                        <td><?= esc($log->what_happen) ?></td>
                                        <td><code><?= esc($log->ip_address) ?></code></td>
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

<!-- Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Aktivitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalContent"></div>
        </div>
    </div>
</div>

<!-- REQUIRED SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
function showDetails(index) {
    const logs = <?= json_encode($logs) ?>;
    const log = logs[index];

    document.getElementById('modalContent').innerHTML = `
        <table class="table table-sm">
            <tr><td>Tanggal</td><td>${new Date(log.happens_at).toLocaleString('id-ID')}</td></tr>
            <tr><td>Aktivitas</td><td>${log.what_happen}</td></tr>
            <tr><td>IP Address</td><td>${log.ip_address || '-'}</td></tr>
            <tr><td>User Agent</td><td>${log.user_agent || '-'}</td></tr>
        </table>
    `;

    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();
}

$(document).ready(function() {
    $('.datatable').DataTable({
        responsive: true,
        ordering: true,
        paging: true,
        pageLength: 10,
        lengthChange: false,
        searching: false,
        info: false,
        dom: 'rtp',
        order: [[1, 'desc']],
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