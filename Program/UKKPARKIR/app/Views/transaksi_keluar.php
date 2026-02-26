<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); color: #292F36;">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <div class="text-center mb-4">
          <h3 style="color: #292F36; font-weight: bold; margin-bottom: 0.5rem;">
            <i class="fas fa-sign-out-alt" style="color: #64BDB9; margin-right: 10px;"></i>
            Transaksi Parkir Keluar
          </h3>
          <p style="color: #8F7A6E; margin: 0; font-size: 14px;">Proses checkout kendaraan dan cetak struk</p>
        </div>

        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px; border-left: 4px solid #28a745;">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 10px; border-left: 4px solid #dc3545;">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/transaksi/keluar') ?>" method="POST" id="formKeluar">
          <div class="row">
            <div class="col-md-12">
              <div class="card" style="border: none; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); margin-bottom: 20px;">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-car" style="color: #64BDB9; font-size: 20px; margin-right: 10px;"></i>
                    <h5 class="card-title mb-0" style="color: #292F36; font-weight: 600;">Informasi Kendaraan</h5>
                  </div>
                  
                  <div class="row">
                    <div class="col-md-12">
                      <label for="plat_nomor" class="form-label" style="font-weight: 500; color: #292F36;">
                        <i class="fas fa-id-card me-2"></i>Plat Nomor Kendaraan
                      </label>
                      <div class="input-group mb-3">
                        <input type="text" class="form-control" id="plat_nomor" name="plat_nomor" 
                               placeholder="Contoh: B 1234 ABC" 
                               style="border: 2px solid #E0DBD8; border-radius: 10px; padding: 12px 15px; font-size: 16px;" 
                               required>
                        <button type="button" class="btn" style="background-color: #64BDB9; color: white; border: none; border-radius: 0 10px 10px 0; padding: 12px 20px; font-weight: 600;" onclick="checkPlatNomor()">
                          <i class="fas fa-search me-2"></i>Cek
                        </button>
                      </div>
                      <small class="text-muted" style="font-size: 13px;">
                        <i class="fas fa-info-circle me-1"></i>
                        Masukkan plat nomor kendaraan yang akan keluar, lalu klik "Cek"
                      </small>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-12">
                      <label for="transaksi_id" class="form-label" style="font-weight: 500; color: #292F36;">
                        <i class="fas fa-list-alt me-2"></i>Transaksi Aktif
                      </label>
                      <select class="form-select" name="transaksi_id" id="transaksi_id" 
                              style="border: 2px solid #E0DBD8; border-radius: 10px; padding: 12px 15px; font-size: 16px;" required>
                        <option value="">-- Pilih Transaksi --</option>
                        <?php if (isset($transaksi_aktif) && $transaksi_aktif): ?>
                          <?php foreach ($transaksi_aktif as $t): ?>
                            <option value="<?= $t['id_parkir'] ?>" 
                                    data-waktu-masuk="<?= $t['waktu_masuk'] ?>"
                                    data-tarif="<?= $t['tarif_per_jam'] ?>"
                                    data-area="<?= $t['nama_area'] ?>"
                                    data-id-kendaraan="<?= $t['id_kendaraan'] ?>"
                                    data-jenis-kendaraan="<?= $t['jenis_kendaraan'] ?>"
                                    data-pemilik="<?= $t['pemilik'] ?>">
                              <?= $t['plat_nomor'] ?> - Masuk: <?= date('H:i, d M Y', strtotime($t['waktu_masuk'])) ?> - Area: <?= $t['nama_area'] ?>
                            </option>
                          <?php endforeach; ?>
                        <?php endif; ?>
                      </select>
                      <small class="text-muted" style="font-size: 13px;">
                        <i class="fas fa-info-circle me-1"></i>
                        Pilih transaksi yang akan diselesaikan
                      </small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="card" style="border: none; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); margin-bottom: 20px;">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-clock" style="color: #64BDB9; font-size: 20px; margin-right: 10px;"></i>
                    <h5 class="card-title mb-0" style="color: #292F36; font-weight: 600;">Waktu Keluar</h5>
                  </div>
                  
                  <label for="waktu_keluar" class="form-label" style="font-weight: 500; color: #292F36;">
                    <i class="fas fa-calendar-alt me-2"></i>Tanggal & Jam Keluar
                  </label>
                  <input type="datetime-local" class="form-control" id="waktu_keluar" name="waktu_keluar" 
                         style="border: 2px solid #E0DBD8; border-radius: 10px; padding: 12px 15px; font-size: 16px;" required>
                  <small class="text-muted" style="font-size: 13px;">
                    <i class="fas fa-info-circle me-1"></i>
                    Biarkan kosong untuk menggunakan waktu saat ini
                  </small>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="card" style="border: none; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); margin-bottom: 20px;">
                <div class="card-body">
                  <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-receipt" style="color: #64BDB9; font-size: 20px; margin-right: 10px;"></i>
                    <h5 class="card-title mb-0" style="color: #292F36; font-weight: 600;">Detail Transaksi</h5>
                  </div>
                  
                  <div id="transaksi_detail" class="alert alert-info" style="display: none; border-radius: 10px; border-left: 4px solid #17a2b8; background-color: #f8f9fa;">
                    <div id="transaksi_info"></div>
                    <hr style="border-color: #dee2e6;">
                    <div id="perhitungan_biaya"></div>
                  </div>
                  
                  <div id="empty_detail" class="text-center text-muted py-4">
                    <i class="fas fa-info-circle fa-2x mb-2" style="color: #dee2e6;"></i>
                    <p style="margin: 0; font-size: 14px;">Detail transaksi akan muncul di sini</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <button type="submit" class="btn btn-lg" style="background-color: #64BDB9; color: white; border: none; padding: 12px 30px; border-radius: 10px; font-weight: 600; box-shadow: 0 5px 15px rgba(164,31,19,0.3);">
                    <i class="fas fa-check-circle me-2"></i>Proses Keluar
                  </button>
                  <button type="button" class="btn btn-lg" style="background-color: #28a745; color: white; border: none; padding: 12px 30px; border-radius: 10px; font-weight: 600; box-shadow: 0 5px 15px rgba(40,167,69,0.3); display: none;" id="btnCetakStruk" onclick="cetakStruk()">
                    <i class="fas fa-print me-2"></i>Cetak Struk
                  </button>
                </div>
                <div>
                  <button type="reset" class="btn" style="background-color: #8F7A6E; color: white; border: none; padding: 12px 25px; border-radius: 10px; font-weight: 600;">
                    <i class="fas fa-redo me-2"></i>Reset
                  </button>
                  <button type="button" class="btn" style="background-color: #6c757d; color: white; border: none; padding: 12px 25px; border-radius: 10px; font-weight: 600;" onclick="window.history.back()">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Hidden Fields -->
          <input type="hidden" name="id_parkir" id="id_parkir">
          <input type="hidden" name="durasi_jam" id="durasi_jam">
          <input type="hidden" name="biaya_total" id="biaya_total">
        </form>

      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const platNomorInput = document.getElementById('plat_nomor');
    const transaksiSelect = document.getElementById('transaksi_id');
    const waktuKeluarInput = document.getElementById('waktu_keluar');
    const transaksiDetail = document.getElementById('transaksi_detail');
    const transaksiInfo = document.getElementById('transaksi_info');
    const perhitunganBiaya = document.getElementById('perhitungan_biaya');
    const idParkirInput = document.getElementById('id_parkir');
    const durasiJamInput = document.getElementById('durasi_jam');
    const biayaTotalInput = document.getElementById('biaya_total');
    const btnCetakStruk = document.getElementById('btnCetakStruk');
    const emptyDetail = document.getElementById('empty_detail');
    
    let transaksiData = [];
    let currentTransaksi = null;
    
    // Simpan data transaksi dari PHP
    <?php if (isset($transaksi_aktif) && $transaksi_aktif): ?>
        transaksiData = <?= json_encode($transaksi_aktif) ?>;
        console.log('Transaksi aktif loaded:', transaksiData.length, 'items');
    <?php else: ?>
        console.log('No transaksi aktif data available');
        transaksiData = [];
    <?php endif; ?>
    
    // Auto-check plat nomor function
    window.checkPlatNomor = function() {
        const platNomor = platNomorInput.value.trim();
        
        console.log('Checking plat nomor:', platNomor);
        console.log('Available transaksi data:', transaksiData);
        
        if (platNomor === '') {
            alert('Masukkan plat nomor terlebih dahulu');
            platNomorInput.focus();
            return;
        }
        
        // Clear current options
        transaksiSelect.innerHTML = '<option value="">-- Pilih Transaksi --</option>';
        transaksiDetail.style.display = 'none';
        btnCetakStruk.style.display = 'none';
        emptyDetail.style.display = 'block';
        
        // Filter transaksi berdasarkan plat nomor (case insensitive)
        const filteredTransaksi = transaksiData.filter(t => {
            const platLower = platNomor.toLowerCase();
            const platDataLower = (t.plat_nomor || '').toLowerCase();
            console.log('Comparing:', platDataLower, 'with:', platLower, 'result:', platDataLower.includes(platLower));
            return platDataLower.includes(platLower);
        });
        
        console.log('Filtered transaksi:', filteredTransaksi);
        
        if (filteredTransaksi.length === 0) {
            // Tampilkan pesan yang lebih informatif
            let message = 'Tidak ada transaksi aktif untuk plat nomor: ' + platNomor;
            
            // Tampilkan plat nomor yang tersedia untuk debugging
            if (transaksiData.length > 0) {
                const availablePlats = transaksiData.map(t => t.plat_nomor).join(', ');
                message += '\n\nPlat nomor yang tersedia:\n' + availablePlats;
            } else {
                message += '\n\nTidak ada transaksi aktif sama sekali.';
            }
            
            alert(message);
            return;
        }
        
        // Auto-select jika hanya ada satu transaksi
        if (filteredTransaksi.length === 1) {
            const t = filteredTransaksi[0];
            console.log('Auto-selecting transaction:', t);
            
            const option = document.createElement('option');
            option.value = t.id_parkir;
            option.setAttribute('data-waktu-masuk', t.waktu_masuk);
            option.setAttribute('data-tarif', t.tarif_per_jam);
            option.setAttribute('data-area', t.nama_area);
            option.setAttribute('data-id-kendaraan', t.id_kendaraan);
            option.setAttribute('data-jenis-kendaraan', t.jenis_kendaraan);
            option.setAttribute('data-pemilik', t.pemilik);
            option.selected = true;
            option.textContent = `${t.plat_nomor} - Masuk: ${new Date(t.waktu_masuk).toLocaleString('id-ID')} - Area: ${t.nama_area}`;
            transaksiSelect.appendChild(option);
            
            // Trigger change event
            transaksiSelect.dispatchEvent(new Event('change'));
        } else {
            // Add all filtered options
            console.log('Multiple transactions found, adding all options');
            filteredTransaksi.forEach(t => {
                const option = document.createElement('option');
                option.value = t.id_parkir;
                option.setAttribute('data-waktu-masuk', t.waktu_masuk);
                option.setAttribute('data-tarif', t.tarif_per_jam);
                option.setAttribute('data-area', t.nama_area);
                option.setAttribute('data-id-kendaraan', t.id_kendaraan);
                option.setAttribute('data-jenis-kendaraan', t.jenis_kendaraan);
                option.setAttribute('data-pemilik', t.pemilik);
                option.textContent = `${t.plat_nomor} - Masuk: ${new Date(t.waktu_masuk).toLocaleString('id-ID')} - Area: ${t.nama_area}`;
                transaksiSelect.appendChild(option);
            });
        }
    };
    
    // Cetak struk function
    window.cetakStruk = function() {
        if (!currentTransaksi) {
            alert('Pilih transaksi terlebih dahulu');
            return;
        }
        
        // Buka window baru untuk struk
        const strukWindow = window.open('', '_blank', 'width=400,height=600');
        strukWindow.document.write(`
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Struk Parkir</title>
                <style>
                    body { font-family: 'Courier New', monospace; margin: 0; padding: 20px; }
                    .struk-container { max-width: 400px; margin: 0 auto; }
                    .header { text-align: center; border-bottom: 2px dashed #333; padding-bottom: 10px; margin-bottom: 20px; }
                    .header h2 { margin: 0; font-size: 18px; font-weight: bold; }
                    .header p { margin: 5px 0; font-size: 12px; }
                    .content { line-height: 1.6; }
                    .row { display: flex; justify-content: space-between; margin: 5px 0; font-size: 14px; }
                    .label { font-weight: bold; }
                    .value { text-align: right; }
                    .total { border-top: 2px solid #333; border-bottom: 2px dashed #333; padding: 10px 0; margin: 15px 0; font-weight: bold; font-size: 16px; }
                    .footer { text-align: center; margin-top: 20px; font-size: 12px; border-top: 1px dashed #333; padding-top: 10px; }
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
                        <div class="row"><span class="label">No. Struk:</span><span class="value">${currentTransaksi.id_parkir}</span></div>
                        <div class="row"><span class="label">Tanggal:</span><span class="value">${new Date().toLocaleString('id-ID')}</span></div>
                        <div class="row"><span class="label">Plat Nomor:</span><span class="value">${currentTransaksi.plat_nomor}</span></div>
                        <div class="row"><span class="label">Jenis Kendaraan:</span><span class="value">${currentTransaksi.jenis_kendaraan}</span></div>
                        <div class="row"><span class="label">Area Parkir:</span><span class="value">${currentTransaksi.nama_area}</span></div>
                        <div class="row"><span class="label">Waktu Masuk:</span><span class="value">${new Date(currentTransaksi.waktu_masuk).toLocaleString('id-ID')}</span></div>
                        <div class="row"><span class="label">Waktu Keluar:</span><span class="value">${new Date(waktuKeluarInput.value).toLocaleString('id-ID')}</span></div>
                        <div class="row"><span class="label">Durasi:</span><span class="value">${durasiJamInput.value} jam</span></div>
                        <div class="total">
                            <div class="row"><span class="label">TOTAL BAYAR:</span><span class="value">Rp ${parseInt(biayaTotalInput.value).toLocaleString('id-ID')}</span></div>
                        </div>
                        <div class="row"><span class="label">Petugas:</span><span class="value">${currentTransaksi.nama_petugas || '-'}</span></div>
                    </div>
                    <div class="footer">
                        <p>Terima kasih atas kunjungan Anda</p>
                        <p>** SIMPAN STRUK INI SEBAGAI BUKTI **</p>
                    </div>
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
    };
    
    // Filter transaksi berdasarkan plat nomor (manual input)
    platNomorInput.addEventListener('input', function() {
        const platNomor = this.value.trim();
        
        // Clear current options
        transaksiSelect.innerHTML = '<option value="">-- Pilih Transaksi --</option>';
        transaksiDetail.style.display = 'none';
        btnCetakStruk.style.display = 'none';
        emptyDetail.style.display = 'block';
        
        if (platNomor === '') {
            return;
        }
        
        // Filter transaksi berdasarkan plat nomor
        const filteredTransaksi = transaksiData.filter(t => 
            t.plat_nomor.toLowerCase().includes(platNomor.toLowerCase())
        );
        
        // Add filtered options
        filteredTransaksi.forEach(t => {
            const option = document.createElement('option');
            option.value = t.id_parkir;
            option.setAttribute('data-waktu-masuk', t.waktu_masuk);
            option.setAttribute('data-tarif', t.tarif_per_jam);
            option.setAttribute('data-area', t.nama_area);
            option.setAttribute('data-id-kendaraan', t.id_kendaraan);
            option.setAttribute('data-jenis-kendaraan', t.jenis_kendaraan);
            option.setAttribute('data-pemilik', t.pemilik);
            option.textContent = `${t.plat_nomor} - Masuk: ${new Date(t.waktu_masuk).toLocaleString('id-ID')} - Area: ${t.nama_area}`;
            transaksiSelect.appendChild(option);
        });
    });
    
    // Tampilkan detail transaksi saat dipilih
    transaksiSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (!selectedOption.value) {
            transaksiDetail.style.display = 'none';
            btnCetakStruk.style.display = 'none';
            emptyDetail.style.display = 'block';
            currentTransaksi = null;
            return;
        }
        
        const waktuMasuk = selectedOption.getAttribute('data-waktu-masuk');
        const tarifPerJam = parseFloat(selectedOption.getAttribute('data-tarif'));
        const area = selectedOption.getAttribute('data-area');
        const platNomor = selectedOption.textContent.split(' - ')[0];
        const idKendaraan = selectedOption.getAttribute('data-id-kendaraan');
        const jenisKendaraan = selectedOption.getAttribute('data-jenis-kendaraan');
        const pemilik = selectedOption.getAttribute('data-pemilik');
        
        // Set current transaksi data
        currentTransaksi = {
            id_parkir: selectedOption.value,
            plat_nomor: platNomor,
            jenis_kendaraan: jenisKendaraan,
            nama_area: area,
            waktu_masuk: waktuMasuk,
            id_kendaraan: idKendaraan,
            pemilik: pemilik,
            nama_petugas: '<?= session()->get('username') ?>'
        };
        
        // Set hidden fields
        idParkirInput.value = selectedOption.value;
        
        // Tampilkan informasi transaksi
        transaksiInfo.innerHTML = `
            <strong>Plat Nomor:</strong> ${platNomor}<br>
            <strong>Jenis Kendaraan:</strong> ${jenisKendaraan}<br>
            <strong>Pemilik:</strong> ${pemilik}<br>
            <strong>Waktu Masuk:</strong> ${new Date(waktuMasuk).toLocaleString('id-ID')}<br>
            <strong>Area Parkir:</strong> ${area}<br>
            <strong>Tarif:</strong> Rp ${tarifPerJam.toLocaleString('id-ID')}/jam
        `;
        
        // Hitung durasi dan biaya
        hitungBiaya(waktuMasuk, tarifPerJam);
        
        transaksiDetail.style.display = 'block';
        btnCetakStruk.style.display = 'inline-block';
        emptyDetail.style.display = 'none';
    });
    
    // Hitung biaya saat waktu keluar berubah
    waktuKeluarInput.addEventListener('change', function() {
        const selectedOption = transaksiSelect.options[transaksiSelect.selectedIndex];
        if (selectedOption.value) {
            const waktuMasuk = selectedOption.getAttribute('data-waktu-masuk');
            const tarifPerJam = parseFloat(selectedOption.getAttribute('data-tarif'));
            hitungBiaya(waktuMasuk, tarifPerJam);
        }
    });
    
    function hitungBiaya(waktuMasuk, tarifPerJam) {
        const waktuKeluar = waktuKeluarInput.value ? new Date(waktuKeluarInput.value) : new Date();
        const waktuMasukDate = new Date(waktuMasuk);
        
        // Hitung durasi dalam jam
        const durasiMs = waktuKeluar - waktuMasukDate;
        const durasiJam = Math.max(1, Math.ceil(durasiMs / (1000 * 60 * 60))); // Minimal 1 jam
        
        // Hitung biaya total
        const biayaTotal = durasiJam * tarifPerJam;
        
        // Update hidden fields
        durasiJamInput.value = durasiJam;
        biayaTotalInput.value = biayaTotal;
        
        // Tampilkan perhitungan
        perhitunganBiaya.innerHTML = `
            <strong>Perhitungan Biaya:</strong><br>
            Durasi: ${durasiJam} jam<br>
            Tarif per jam: Rp ${tarifPerJam.toLocaleString('id-ID')}<br>
            <strong>Total Biaya: Rp ${biayaTotal.toLocaleString('id-ID')}</strong>
        `;
    }
    
    // Set waktu keluar default ke waktu saat ini
    const now = new Date();
    const localDateTime = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
    waktuKeluarInput.value = localDateTime;
    
    // Form validation
    document.getElementById('formKeluar').addEventListener('submit', function(e) {
        const platNomor = platNomorInput.value.trim();
        const transaksiId = transaksiSelect.value;
        const idParkir = idParkirInput.value;
        
        if (!platNomor) {
            e.preventDefault();
            alert('Masukkan plat nomor kendaraan');
            platNomorInput.focus();
            return false;
        }
        
        if (!transaksiId || !idParkir) {
            e.preventDefault();
            alert('Pilih transaksi yang akan diselesaikan');
            transaksiSelect.focus();
            return false;
        }
        
        if (!durasiJamInput.value || !biayaTotalInput.value) {
            e.preventDefault();
            alert('Perhitungan biaya belum selesai. Silakan pilih transaksi dan tunggu perhitungan selesai.');
            return false;
        }
        
        return true;
    });
});
</script>
