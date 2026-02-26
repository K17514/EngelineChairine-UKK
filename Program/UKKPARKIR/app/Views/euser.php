<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Edit User</h3>

        <form action="<?= base_url('/simpanuser') ?>" method="POST" enctype="multipart/form-data">
          <table style="width: 100%;">
            <tr>
              <td style="padding-bottom: 10px;"><label for="username" style="font-weight: 500; color: #292F36;">Username</label></td>
              <td style="padding-bottom: 10px;">
                <input type="text" class="form-control" id="username" name="username" value="<?= $user['username'] ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;">
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label for="nama_lengkap" style="font-weight: 500; color: #292F36;">Nama Lengkap</label></td>
              <td style="padding-bottom: 10px;">
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= isset($user['nama_lengkap']) ? htmlspecialchars($user['nama_lengkap']) : '' ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;">
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;"><label for="email" style="font-weight: 500; color: #292F36;">Email</label></td>
              <td style="padding-bottom: 10px;">
                <input type="email" class="form-control" id="email" name="email" value="<?= $user['email'] ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;">
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;">
                <label>Password (Kosongkan jika tidak diubah)</label>
              </td>
              <td>
                <input type="password"
                  class="form-control"
                  name="password"
                  placeholder="Kosongkan jika tidak diubah">
              </td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-top: 10px;">
                <input type="hidden" value="<?= $user['id_user'] ?>" name="id">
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