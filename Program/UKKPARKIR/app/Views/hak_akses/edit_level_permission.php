<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color:#E0DBD8;">
    <div class="container">
        <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
            <div class="custom-block d-flex flex-column" style="background-color:#FAF5F1; border-radius:16px; box-shadow:0 4px 10px rgba(0,0,0,0.1); padding: 2rem;">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 style="color: #292F36; font-weight: bold;">Edit Level & Assign Permission</h3>
                        <p class="text-subtitle text-muted mb-0">Edit level dan tetapkan permission untuk form/menu</p>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?= base_url('hak_akses') ?>">Hak Akses</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Level & Permission</li>
                        </ol>
                    </nav>
                </div>

                <div class="card" style="border-radius: 10px; border: none; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background-color: #64BDB9; color: white; border-radius: 10px 10px 0 0;">
                        <h5 class="mb-0 text-white"><i class="bi bi-shield-pencil"></i> Form Edit Level</h5>
                    </div>
                    <div class="card-body">
                <form class="form form-horizontal" action="<?= base_url('hak_akses/aksi_edit_level') ?>" method="post">
                    <input type="hidden" name="id_level" value="<?= $level['id_level'] ?>">
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-12">
                                <label for="nama_level">Nama Level</label>
                                <div class="form-group">
                                    <input type="text" id="nama_level" class="form-control" name="nama_level" placeholder="Contoh: Admin, Manager, Staff" value="<?= esc($level['nama_level']) ?>" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <h5 class="mt-3">Assign Permissions</h5>
                                <p class="text-muted">Pilih form/menu yang dapat diakses oleh level ini</p>

                                <div class="table-responsive">
                                    <table class="table table-borderless">
                                        <thead>
                                            <tr>
                                                <th>Select</th>
                                                <th>Form/Menu</th>
                                                <th>Can Read</th>
                                                <th>Can Create</th>
                                                <th>Can Approve</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($forms as $form): ?>
                                            <?php
                                            $existing_perm = array_filter($existing_permissions, function($p) use ($form) {
                                                return $p['id_form'] == $form['id_form'];
                                            });
                                            $perm = !empty($existing_perm) ? reset($existing_perm) : null;
                                            $isChecked = $perm !== null;
                                            ?>
                                            <tr>
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input master-checkbox" type="checkbox" id="select_<?= $form['id_form'] ?>" data-form-id="<?= $form['id_form'] ?>" data-jenis="<?= $form['jenis_form'] ?>" <?= $isChecked ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="select_<?= $form['id_form'] ?>"></label>
                                                    </div>
                                                    <div id="hidden_<?= $form['id_form'] ?>"></div>
                                                </td>
                                                <td>
                                                    <strong><?= esc($form['deskripsi']) ?></strong>
                                                    <br><small class="text-muted">Route: <?= esc($form['route']) ?> | Type: <?= esc($form['jenis_form']) ?></small>
                                                </td>
                                                <td>
                                                    <?php if ($form['jenis_form'] == 'table'): ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input sub-checkbox" type="checkbox" name="permissions[<?= $form['id_form'] ?>][can_read]" id="read_<?= $form['id_form'] ?>" value="1" data-form-id="<?= $form['id_form'] ?>" <?= $perm && $perm['can_read'] ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="read_<?= $form['id_form'] ?>"></label>
                                                    </div>
                                                    <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($form['jenis_form'] == 'table'): ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input sub-checkbox" type="checkbox" name="permissions[<?= $form['id_form'] ?>][can_create]" id="create_<?= $form['id_form'] ?>" value="1" data-form-id="<?= $form['id_form'] ?>" <?= $perm && $perm['can_create'] ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="create_<?= $form['id_form'] ?>"></label>
                                                    </div>
                                                    <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($form['jenis_form'] == 'table'): ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input sub-checkbox" type="checkbox" name="permissions[<?= $form['id_form'] ?>][can_approve]" id="approve_<?= $form['id_form'] ?>" value="1" data-form-id="<?= $form['id_form'] ?>" <?= $perm && $perm['can_approve'] ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="approve_<?= $form['id_form'] ?>"></label>
                                                    </div>
                                                    <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        // Initialize hidden inputs for pre-checked input forms
                                        document.querySelectorAll('.master-checkbox').forEach(function(master) {
                                            const formId = master.getAttribute('data-form-id');
                                            const jenis = master.getAttribute('data-jenis');
                                            const hiddenDiv = document.getElementById('hidden_' + formId);
                                            if (jenis !== 'table' && master.checked) {
                                                hiddenDiv.innerHTML = '<input type="hidden" name="permissions[' + formId + '][can_read]" value="1"><input type="hidden" name="permissions[' + formId + '][can_create]" value="1"><input type="hidden" name="permissions[' + formId + '][can_approve]" value="1">';
                                            }
                                        });

                                        // Add change event listeners
                                        document.querySelectorAll('.master-checkbox').forEach(function(master) {
                                            master.addEventListener('change', function() {
                                                const formId = this.getAttribute('data-form-id');
                                                const jenis = this.getAttribute('data-jenis');
                                                const hiddenDiv = document.getElementById('hidden_' + formId);
                                                if (jenis === 'table') {
                                                    const subCheckboxes = document.querySelectorAll(`.sub-checkbox[data-form-id="${formId}"]`);
                                                    subCheckboxes.forEach(function(sub) {
                                                        sub.checked = master.checked;
                                                    });
                                                } else {
                                                    // For input forms, add hidden inputs for permissions
                                                    if (master.checked) {
                                                        hiddenDiv.innerHTML = '<input type="hidden" name="permissions[' + formId + '][can_read]" value="1"><input type="hidden" name="permissions[' + formId + '][can_create]" value="1"><input type="hidden" name="permissions[' + formId + '][can_approve]" value="1">';
                                            } else {
                                                hiddenDiv.innerHTML = '';
                                            }
                                                }
                                            });
                                        });
                                    });
                                </script>
                            </div>

                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-1 mb-1">Update Level & Simpan Permission</button>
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
