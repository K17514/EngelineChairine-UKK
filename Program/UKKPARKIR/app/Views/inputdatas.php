<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <!-- Nav Tabs -->
        <ul class="nav nav-tabs mb-4" id="inputTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="user-tab" data-bs-toggle="tab" data-bs-target="#user-form" type="button" role="tab">Tambah User</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="kendaraan-tab" data-bs-toggle="tab" data-bs-target="#kendaraan-form" type="button" role="tab">Tambah Kendaraan</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tarif-tab" data-bs-toggle="tab" data-bs-target="#tarif-form" type="button" role="tab">Tambah Tarif</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="area-parkir-tab" data-bs-toggle="tab" data-bs-target="#area-parkir-form" type="button" role="tab">Tambah Area Parkir</button>
          </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="inputTabsContent">

          <!-- User Form -->
          <div class="tab-pane fade show active" id="user-form" role="tabpanel">
            <h3 style="font-weight: bold; margin-bottom: 1.5rem; color: #292F36;">Tambah User</h3>
            <form action="<?= base_url('/inputuser') ?>" method="POST" enctype="multipart/form-data">
              <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
              </div>
              <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
              </div>
              <button type="submit" class="btn btn-success" style="background-color: #64BDB9">Simpan</button>
            </form>
          </div>

          <!-- Kendaraan Form -->
          <div class="tab-pane fade" id="kendaraan-form" role="tabpanel">
            <h3 style="font-weight: bold; margin-bottom: 1.5rem; color: #292F36;">Tambah Kendaraan</h3>
            
            <!-- Alert container for duplicate validation -->
            <div id="plat-alert-container"></div>
            
            <form action="<?= base_url('/kendaraan/store') ?>" method="POST" id="kendaraan-form">
              <div class="mb-3">
                <label for="plat_nomor" class="form-label">Plat Nomor</label>
                <input type="text" class="form-control" id="plat_nomor" name="plat_nomor" required placeholder="Contoh: B 1234 ABC">
                <small class="text-muted">Masukkan plat nomor kendaraan (unik)</small>
              </div>
              <div class="mb-3">
                <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                <select class="form-control" id="jenis_kendaraan" name="jenis_kendaraan" required>
                  <option value="">-- Pilih Jenis Kendaraan --</option>
                  <option value="motor">Motor</option>
                  <option value="mobil">Mobil</option>
                  <option value="lainnya">Lainnya</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="warna" class="form-label">Warna Kendaraan</label>
                <input type="text" class="form-control" id="warna" name="warna" required placeholder="Contoh: Merah, Hitam, Putih">
              </div>
              <div class="mb-3">
                <label for="pemilik" class="form-label">Nama Pemilik</label>
                <input type="text" class="form-control" id="pemilik" name="pemilik" required placeholder="Nama lengkap pemilik kendaraan">
              </div>
              <button type="submit" class="btn btn-success" style="background-color: #64BDB9" id="submit-kendaraan">Simpan</button>
            </form>
          </div>

          <!-- Tarif Form -->
          <div class="tab-pane fade" id="tarif-form" role="tabpanel">
            <h3 style="font-weight: bold; margin-bottom: 1.5rem; color: #292F36;">Tambah Tarif Parkir</h3>
            <form action="<?= base_url('/tarif/store') ?>" method="POST">
              <div class="mb-3">
                <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                <select class="form-control" id="jenis_kendaraan" name="jenis_kendaraan" required>
                  <option value="">-- Pilih Jenis Kendaraan --</option>
                  <option value="motor">Motor</option>
                  <option value="mobil">Mobil</option>
                  <option value="lainnya">Lainnya</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="tarif_per_jam" class="form-label">Tarif per Jam (Rp)</label>
                <input type="number" class="form-control" id="tarif_per_jam" name="tarif_per_jam" required min="0" placeholder="Contoh: 2000">
              </div>
              <button type="submit" class="btn btn-success" style="background-color: #64BDB9">Simpan</button>
            </form>
          </div>

          <!-- Area Parkir Form -->
          <div class="tab-pane fade" id="area-parkir-form" role="tabpanel">
            <h3 style="font-weight: bold; margin-bottom: 1.5rem; color: #292F36;">Tambah Area Parkir</h3>
            <form action="<?= base_url('/area-parkir/store') ?>" method="POST">
              <div class="mb-3">
                <label for="nama_area" class="form-label">Nama Area</label>
                <input type="text" class="form-control" id="nama_area" name="nama_area" required placeholder="Contoh: Area A, Area B, Basement">
              </div>
              <div class="mb-3">
                <label for="kapasitas" class="form-label">Kapasitas Total</label>
                <input type="number" class="form-control" id="kapasitas" name="kapasitas" required min="1" placeholder="Jumlah maksimal kendaraan">
              </div>
              <div class="alert alert-info">
                <i class="fa fa-info-circle"></i> <strong>Informasi:</strong> Area parkir akan dimulai dengan kondisi kosong (0 terisi).
              </div>
              <button type="submit" class="btn btn-success" style="background-color: #64BDB9">Simpan</button>
            </form>
          </div>

        </div>

      </div>
    </div>
  </div>
</section>
