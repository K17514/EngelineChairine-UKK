<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Deteksi & Penanganan Plat Nomor Duplikat</h3>

        <?php if (isset($duplicates) && !empty($duplicates)): ?>
          <div class="alert alert-warning">
            <h5><i class="fas fa-exclamation-triangle"></i> Ditemukan <?= count($duplicates) ?> plat nomor duplikat</h5>
            <p>Silakan perbaiki data duplikat berikut untuk memastikan integritas data:</p>
          </div>

          <?php foreach ($duplicates as $plat => $vehicles): ?>
            <div class="card mb-4">
              <div class="card-header" style="background-color: #64BDB9; color: white;">
                <h6 class="mb-0">Plat Nomor: <strong><?= $plat ?></strong> (<?= count($vehicles) ?> kendaraan)</h6>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-sm">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Plat Nomor Saat Ini</th>
                        <th>Jenis</th>
                        <th>Warna</th>
                        <th>Pemilik</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($vehicles as $index => $vehicle): ?>
                        <tr class="<?= $index > 0 ? 'table-warning' : '' ?>">
                          <td><?= $vehicle['id_kendaraan'] ?></td>
                          <td>
                            <input type="text" class="form-control form-control-sm" 
                                   id="plat_<?= $vehicle['id_kendaraan'] ?>" 
                                   value="<?= $vehicle['plat_nomor'] ?>" 
                                   <?= $index == 0 ? 'readonly' : '' ?>>
                            <?php if ($index > 0): ?>
                              <small class="text-danger">* Perlu diperbaiki</small>
                            <?php endif; ?>
                          </td>
                          <td><?= ucfirst($vehicle['jenis_kendaraan']) ?></td>
                          <td><?= $vehicle['warna'] ?></td>
                          <td><?= $vehicle['pemilik'] ?></td>
                          <td>
                            <?php if ($index > 0): ?>
                              <button type="button" class="btn btn-sm btn-primary" 
                                      onclick="updatePlat(<?= $vehicle['id_kendaraan'] ?>)">
                                <i class="fas fa-save"></i> Simpan
                              </button>
                            <?php else: ?>
                              <span class="badge bg-success">Dipertahankan</span>
                            <?php endif; ?>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          <?php endforeach; ?>

          <div class="mt-4">
            <button type="button" class="btn btn-success" onclick="fixAllDuplicates()">
              <i class="fas fa-magic"></i> Perbaiki Otomatis
            </button>
            <a href="<?= base_url('/tampildata') ?>" class="btn btn-secondary">
              <i class="fas fa-arrow-left"></i> Kembali
            </a>
          </div>

        <?php else: ?>
          <div class="alert alert-success">
            <h5><i class="fas fa-check-circle"></i> Tidak Ada Duplikat</h5>
            <p>Semua plat nomor sudah unik. Data kendaraan dalam kondisi baik.</p>
          </div>

          <div class="mt-4">
            <a href="<?= base_url('/tampildata') ?>" class="btn btn-primary">
              <i class="fas fa-arrow-left"></i> Kembali ke Data Kendaraan
            </a>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </div>
</section>

<script>
function updatePlat(id) {
    const newPlat = document.getElementById('plat_' + id).value;
    
    if (!newPlat.trim()) {
        alert('Plat nomor tidak boleh kosong!');
        return;
    }
    
    fetch('<?= base_url('/kendaraan/updatePlat') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id_kendaraan=${id}&plat_nomor=${encodeURIComponent(newPlat)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Plat nomor berhasil diperbarui!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat memperbarui plat nomor');
    });
}

function fixAllDuplicates() {
    if (confirm('Apakah Anda ingin memperbaiki semua duplikat secara otomatis? Sistem akan menambahkan suffix pada plat nomor duplikat.')) {
        fetch('<?= base_url('/kendaraan/fixAllDuplicates') ?>', {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memperbaiki duplikat');
        });
    }
}
</script>
