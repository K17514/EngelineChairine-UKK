<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Edit Area Parkir</h3>

        <form action="<?= base_url('/area-parkir/update/' . $area['id_area']) ?>" method="POST">
          <table style="width: 100%;">
            <tr>
              <td style="padding-bottom: 10px;"><label for="nama_area" style="font-weight: 500; color: #292F36;">Nama Area</label></td>
              <td style="padding-bottom: 10px;">
                <input type="text" class="form-control" id="nama_area" name="nama_area" value="<?= $area['nama_area'] ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label for="kapasitas" style="font-weight: 500; color: #292F36;">Kapasitas Total</label></td>
              <td style="padding-bottom: 10px;">
                <input type="number" class="form-control" id="kapasitas" name="kapasitas" value="<?= $area['kapasitas'] ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required min="<?= $area['terisi'] ?>">
                <small class="text-muted">Kapasitas tidak boleh kurang dari jumlah kendaraan yang terisi (<?= $area['terisi'] ?>)</small>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label style="font-weight: 500; color: #292F36;">Status Saat Ini</label></td>
              <td style="padding-bottom: 10px;">
                <div class="alert alert-info" style="margin-bottom: 0;">
                  <strong>Kapasitas Total:</strong> <?= $area['kapasitas'] ?><br>
                  <strong>Terisi:</strong> <?= $area['terisi'] ?><br>
                  <strong>Tersedia:</strong> <?= $area['kapasitas'] - $area['terisi'] ?>
                </div>
              </td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-top: 10px;">
                <input type="hidden" value="<?= $area['id_area'] ?>" name="id_area">
                <button type="submit" class="btn" style="background-color: #64BDB9; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600;">Simpan</button>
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
