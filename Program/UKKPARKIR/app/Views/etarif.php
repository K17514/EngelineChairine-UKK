<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Edit Tarif Parkir</h3>

        <form action="<?= base_url('/tarif/update/' . $tarif['id_tarif']) ?>" method="POST">
          <table style="width: 100%;">
            <tr>
              <td style="padding-bottom: 10px;"><label for="jenis_kendaraan" style="font-weight: 500; color: #292F36;">Jenis Kendaraan</label></td>
              <td style="padding-bottom: 10px;">
                <select class="form-control" name="jenis_kendaraan" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
                  <option value="">-- Pilih Jenis Kendaraan --</option>
                  <option value="motor" <?= ($tarif['jenis_kendaraan'] == 'motor') ? 'selected' : '' ?>>Motor</option>
                  <option value="mobil" <?= ($tarif['jenis_kendaraan'] == 'mobil') ? 'selected' : '' ?>>Mobil</option>
                  <option value="lainnya" <?= ($tarif['jenis_kendaraan'] == 'lainnya') ? 'selected' : '' ?>>Lainnya</option>
                </select>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label for="tarif_per_jam" style="font-weight: 500; color: #292F36;">Tarif per Jam (Rp)</label></td>
              <td style="padding-bottom: 10px;">
                <input type="number" class="form-control" id="tarif_per_jam" name="tarif_per_jam" value="<?= $tarif['tarif_per_jam'] ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required min="0">
              </td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-top: 10px;">
                <input type="hidden" value="<?= $tarif['id_tarif'] ?>" name="id_tarif">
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
