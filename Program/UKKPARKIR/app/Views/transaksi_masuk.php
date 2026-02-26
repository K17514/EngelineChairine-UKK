<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Transaksi Parkir Masuk</h3>

        <form action="<?= base_url('/transaksi/masuk') ?>" method="POST">
          <table style="width: 100%;">
            <tr>
              <td style="padding-bottom: 10px;"><label for="plat_nomor" style="font-weight: 500; color: #292F36;">Plat Nomor Kendaraan</label></td>
              <td style="padding-bottom: 10px;">
                <input type="text" class="form-control" id="plat_nomor" name="plat_nomor" placeholder="Masukkan plat nomor" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
                <small class="text-muted">Masukkan plat nomor kendaraan yang akan parkir</small>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label for="id_area" style="font-weight: 500; color: #292F36;">Area Parkir</label></td>
              <td style="padding-bottom: 10px;">
                <select class="form-control" name="id_area" id="id_area" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
                  <option value="">-- Pilih Area Parkir --</option>
                  <?php if (isset($area_parkir) && $area_parkir): ?>
                    <?php foreach ($area_parkir as $area): ?>
                      <?php if ($area['terisi'] < $area['kapasitas']): ?>
                        <option value="<?= $area['id_area'] ?>"><?= $area['nama_area'] ?> (Tersedia: <?= $area['kapasitas'] - $area['terisi'] ?>)</option>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
                <small class="text-muted">Hanya area yang tersedia yang ditampilkan</small>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label for="id_tarif" style="font-weight: 500; color: #292F36;">Tarif</label></td>
              <td style="padding-bottom: 10px;">
                <select class="form-control" name="id_tarif" id="id_tarif" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
                  <option value="">-- Pilih Tarif --</option>
                  <?php if (isset($tarif) && $tarif): ?>
                    <?php foreach ($tarif as $t): ?>
                      <option value="<?= $t['id_tarif'] ?>" data-jenis="<?= $t['jenis_kendaraan'] ?>" data-tarif="<?= $t['tarif_per_jam'] ?>"><?= ucfirst($t['jenis_kendaraan']) ?> - Rp <?= number_format($t['tarif_per_jam'], 0, ',', '.') ?>/jam</option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label for="waktu_masuk" style="font-weight: 500; color: #292F36;">Waktu Masuk</label></td>
              <td style="padding-bottom: 10px;">
                <input type="datetime-local" class="form-control" id="waktu_masuk" name="waktu_masuk" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
                <small class="text-muted">Biarkan kosong untuk menggunakan waktu saat ini</small>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label style="font-weight: 500; color: #292F36;">Informasi Kendaraan</label></td>
              <td style="padding-bottom: 10px;">
                <div id="kendaraan_info" class="alert alert-info" style="display: none;">
                  <div id="kendaraan_details"></div>
                </div>
                <div id="kendaraan_not_found" class="alert alert-warning" style="display: none;">
                  Kendaraan tidak terdaftar. Silakan daftarkan kendaraan terlebih dahulu.
                </div>
              </td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-top: 10px;">
                <button type="submit" class="btn" style="background-color: #64BDB9; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600;">Simpan Transaksi</button>
                <button type="reset" class="btn" style="background-color: #8F7A6E; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px;">Reset</button>
                <button type="button" class="btn" style="background-color: #8F7A6E; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px;" onclick="window.history.back()">Kembali</button>
              </td>
            </tr>
          </table>
        </form>

      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const platNomorInput = document.getElementById('plat_nomor');
    const kendaraanInfo = document.getElementById('kendaraan_info');
    const kendaraanNotFound = document.getElementById('kendaraan_not_found');
    const kendaraanDetails = document.getElementById('kendaraan_details');
    const idTarifSelect = document.getElementById('id_tarif');
    const form = document.querySelector('form');
    
    let kendaraanData = [];
    let transaksiAktifData = [];
    
    // Simpan data kendaraan dari PHP
    <?php if (isset($kendaraan) && $kendaraan): ?>
        kendaraanData = <?= json_encode($kendaraan) ?>;
        console.log('Kendaraan data loaded:', kendaraanData);
    <?php else: ?>
        console.log('No kendaraan data available');
    <?php endif; ?>
    
    // Simpan data transaksi aktif dari PHP
    <?php if (isset($transaksi_aktif) && $transaksi_aktif): ?>
        transaksiAktifData = <?= json_encode($transaksi_aktif) ?>;
        console.log('Transaksi aktif data loaded:', transaksiAktifData);
    <?php else: ?>
        console.log('No transaksi aktif data available');
    <?php endif; ?>
    
    // Cari kendaraan berdasarkan plat nomor
    platNomorInput.addEventListener('input', function() {
        const platNomor = this.value.trim();
        
        if (platNomor === '') {
            kendaraanInfo.style.display = 'none';
            kendaraanNotFound.style.display = 'none';
            return;
        }
        
        // Delay search to allow typing
        setTimeout(() => {
            const kendaraan = kendaraanData.find(k => k.plat_nomor.toLowerCase() === platNomor.toLowerCase());
            const transaksiAktif = transaksiAktifData.find(t => t.plat_nomor.toLowerCase() === platNomor.toLowerCase());
            
            if (transaksiAktif) {
                // Tampilkan peringatan transaksi aktif
                kendaraanInfo.style.display = 'none';
                kendaraanNotFound.style.display = 'none';
                
                // Buat alert khusus untuk transaksi aktif
                const existingAlert = document.getElementById('transaksi_aktif_alert');
                if (existingAlert) {
                    existingAlert.remove();
                }
                
                const alertDiv = document.createElement('div');
                alertDiv.id = 'transaksi_aktif_alert';
                alertDiv.className = 'alert alert-danger';
                alertDiv.innerHTML = `
                    <strong>Peringatan!</strong> Kendaraan dengan plat nomor <strong>${platNomor}</strong> masih berada di dalam area parkir.<br>
                    <small>Waktu masuk: ${new Date(transaksiAktif.waktu_masuk).toLocaleString('id-ID')}</small>
                `;
                
                kendaraanInfo.parentNode.insertBefore(alertDiv, kendaraanInfo);
                
                // Disable submit button
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Tidak Dapat Diproses - Kendaraan Masih di Area Parkir';
                
            } else if (kendaraan) {
                // Hapus alert transaksi aktif jika ada
                const existingAlert = document.getElementById('transaksi_aktif_alert');
                if (existingAlert) {
                    existingAlert.remove();
                }
                
                // Enable submit button
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Simpan Transaksi';
                
                kendaraanDetails.innerHTML = `
                    <strong>Plat Nomor:</strong> ${kendaraan.plat_nomor}<br>
                    <strong>Jenis Kendaraan:</strong> ${kendaraan.jenis_kendaraan}<br>
                    <strong>Warna:</strong> ${kendaraan.warna}<br>
                    <strong>Pemilik:</strong> ${kendaraan.pemilik}
                `;
                kendaraanInfo.style.display = 'block';
                kendaraanNotFound.style.display = 'none';
                
                // Auto-select tarif berdasarkan jenis kendaraan
                const tarifOption = Array.from(idTarifSelect.options).find(option => 
                    option.dataset.jenis === kendaraan.jenis_kendaraan
                );
                if (tarifOption) {
                    idTarifSelect.value = tarifOption.value;
                }
            } else {
                // Hapus alert transaksi aktif jika ada
                const existingAlert = document.getElementById('transaksi_aktif_alert');
                if (existingAlert) {
                    existingAlert.remove();
                }
                
                // Enable submit button
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Simpan Transaksi';
                
                kendaraanInfo.style.display = 'none';
                kendaraanNotFound.style.display = 'block';
            }
        }, 300); // 300ms delay for typing
    });
    
    // Set waktu masuk default ke waktu saat ini
    const waktuMasukInput = document.getElementById('waktu_masuk');
    const now = new Date();
    const localDateTime = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
    waktuMasukInput.value = localDateTime;
});
</script>
