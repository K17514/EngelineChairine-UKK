<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Edit Kendaraan</h3>

        <!-- Alert container for duplicate validation -->
        <div id="plat-alert-container"></div>

        <form action="<?= base_url('/kendaraan/update/' . $kendaraan['id_kendaraan']) ?>" method="POST" id="kendaraan-edit-form">
          <table style="width: 100%;">
            <tr>
              <td style="padding-bottom: 10px;"><label for="plat_nomor" style="font-weight: 500; color: #292F36;">Plat Nomor</label></td>
              <td style="padding-bottom: 10px;">
                <input type="text" class="form-control" id="plat_nomor" name="plat_nomor" value="<?= $kendaraan['plat_nomor'] ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
                <small class="text-muted">Masukkan plat nomor kendaraan (unik)</small>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label for="jenis_kendaraan" style="font-weight: 500; color: #292F36;">Jenis Kendaraan</label></td>
              <td style="padding-bottom: 10px;">
                <select class="form-control" name="jenis_kendaraan" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
                  <option value="">-- Pilih Jenis Kendaraan --</option>
                  <option value="motor" <?= ($kendaraan['jenis_kendaraan'] == 'motor') ? 'selected' : '' ?>>Motor</option>
                  <option value="mobil" <?= ($kendaraan['jenis_kendaraan'] == 'mobil') ? 'selected' : '' ?>>Mobil</option>
                  <option value="lainnya" <?= ($kendaraan['jenis_kendaraan'] == 'lainnya') ? 'selected' : '' ?>>Lainnya</option>
                </select>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label for="warna" style="font-weight: 500; color: #292F36;">Warna Kendaraan</label></td>
              <td style="padding-bottom: 10px;">
                <input type="text" class="form-control" id="warna" name="warna" value="<?= $kendaraan['warna'] ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label for="pemilik" style="font-weight: 500; color: #292F36;">Nama Pemilik</label></td>
              <td style="padding-bottom: 10px;">
                <input type="text" class="form-control" id="pemilik" name="pemilik" value="<?= $kendaraan['pemilik'] ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
              </td>
            </tr>
  
            <tr>
              <td></td>
              <td style="padding-top: 10px;">
                <input type="hidden" value="<?= $kendaraan['id_kendaraan'] ?>" name="id_kendaraan">
                <button type="submit" class="btn" style="background-color: #64BDB9; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600;" id="submit-kendaraan-edit">Simpan</button>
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

