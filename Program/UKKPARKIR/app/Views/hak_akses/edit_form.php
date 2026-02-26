<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color:#E0DBD8;">
    <div class="container">
        <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
            <div class="custom-block d-flex flex-column" style="background-color:#FAF5F1; border-radius:16px; box-shadow:0 4px 10px rgba(0,0,0,0.1); padding: 2rem;">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 style="color: #292F36; font-weight: bold;">Edit Form</h3>
                        <p class="text-subtitle text-muted mb-0">Edit menu/form yang ada</p>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?= base_url('hak_akses') ?>">Hak Akses</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Form</li>
                        </ol>
                    </nav>
                </div>

                <div class="card" style="border-radius: 10px; border: none; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background-color: #64BDB9; color: white; border-radius: 10px 10px 0 0;">
                        <h5 class="mb-0 text-white"><i class="bi bi-pencil"></i> Form Edit Menu/Form</h5>
                    </div>
                    <div class="card-body">
                <form class="form form-horizontal" action="<?= base_url('hak_akses/aksi_edit_form') ?>" method="post">
                    <input type="hidden" name="id_form" value="<?= $form['id_form'] ?>">
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="deskripsi">Deskripsi Form</label>
                                <div class="form-group">
                                    <input type="text" id="deskripsi" class="form-control" name="deskripsi" placeholder="Contoh: Data User" value="<?= esc($form['deskripsi']) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="route">Route</label>
                                <div class="form-group">
                                    <input type="text" id="route" class="form-control" name="route" placeholder="Contoh: user" value="<?= esc($form['route']) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="icon">Icon</label>
                                <div class="form-group">
                                    <input type="text" id="icon" class="form-control" name="icon" placeholder="Contoh: bi bi-person" value="<?= esc($form['icon']) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="jenis_form">Jenis Form</label>
                                <div class="form-group">
                                    <select id="jenis_form" name="jenis_form" class="form-select" required>
                                        <option value="">Pilih Jenis Form</option>
                                        <option value="table" <?= $form['jenis_form'] == 'table' ? 'selected' : '' ?>>Table</option>
                                        <option value="input" <?= $form['jenis_form'] == 'input' ? 'selected' : '' ?>>Input</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-1 mb-1">Update</button>
                                <a href="<?= base_url('hak_akses') ?>" class="btn btn-light-secondary me-1 mb-1">Batal</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
                </div>
            </div>
        </div>
    </div>
</section>
