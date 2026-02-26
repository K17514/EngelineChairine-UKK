<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color:#E0DBD8;">
    <div class="container">
        <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
            <div class="custom-block d-flex flex-column" style="background-color:#FAF5F1; border-radius:16px; box-shadow:0 4px 10px rgba(0,0,0,0.1); padding: 2rem;">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 style="color: #292F36; font-weight: bold;">Hak Akses</h3>
                    <p class="text-subtitle text-muted mb-0">Kelola hak akses pengguna</p>
                </div>
                <!-- Tabs -->
                <ul class="nav nav-tabs" id="hakAksesTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="forms-tab" data-bs-toggle="tab" data-bs-target="#forms" type="button" role="tab" aria-controls="forms" aria-selected="true">
                            <i class="bi bi-file-earmark-plus me-2"></i> Tambah Menu/Form
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="permissions-tab" data-bs-toggle="tab" data-bs-target="#permissions" type="button" role="tab" aria-controls="permissions" aria-selected="false">
                            <i class="bi bi-shield-check me-2"></i> Buat Level & Permission
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="assign-tab" data-bs-toggle="tab" data-bs-target="#assign" type="button" role="tab" aria-controls="assign" aria-selected="false">
                            <i class="bi bi-person-check me-2"></i> Assign Level ke User
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="deleted-tab" data-bs-toggle="tab" data-bs-target="#deleted" type="button" role="tab" aria-controls="deleted" aria-selected="false">
                            <i class="bi bi-trash me-2"></i> Deleted Items
                        </button>
                    </li>
                </ul>

                <div class="tab-content mt-3" id="hakAksesTabContent">
                    <!-- Tab 1: Forms -->
                    <div class="tab-pane fade show active" id="forms" role="tabpanel" aria-labelledby="forms-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Daftar Menu/Form</h5>
                            <a href="<?= base_url('hak_akses/tambah_form') ?>" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Tambah Form
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped" id="table-forms">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Icon</th>
                                        <th>Deskripsi</th>
                                        <th>Route</th>
                                        <th>Jenis Form</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($forms as $form): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><i class="<?= esc($form['icon']) ?>"></i></td>
                                        <td><?= esc($form['deskripsi']) ?></td>
                                        <td><?= esc($form['route']) ?></td>
                                        <td><?= esc($form['jenis_form']) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" onclick="editForm(<?= $form['id_form'] ?>)">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDeleteForm(<?= $form['id_form'] ?>, '<?= esc($form['deskripsi']) ?>')">
                                                <i class="bi bi-trash3"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 2: Permissions -->
                    <div class="tab-pane fade" id="permissions" role="tabpanel" aria-labelledby="permissions-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Level & Permission</h5>
                            <a href="<?= base_url('hak_akses/tambah_level_permission') ?>" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Buat Level Baru
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped" id="table-levels">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Level</th>
                                        <th>Jumlah Permission</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($levels as $level): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($level['nama_level']) ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <!-- Count permissions for this level -->
                                                <?php
                                                $M_group_form = new \App\Models\M_group_form();
                                                echo count($M_group_form->getPermissionsByLevel($level['id_level']));
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-info" onclick="viewPermissions(<?= $level['id_level'] ?>)">
                                                <i class="bi bi-eye"></i> Lihat Permission
                                            </button>
                                            <button class="btn btn-sm btn-warning" onclick="editLevel(<?= $level['id_level'] ?>)">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDeleteLevel(<?= $level['id_level'] ?>, '<?= esc($level['nama_level']) ?>')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 3: Assign Users -->
                    <div class="tab-pane fade" id="assign" role="tabpanel" aria-labelledby="assign-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Assign Level ke User</h5>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignModal">
                                <i class="bi bi-plus-circle"></i> Assign Level
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped" id="table-users">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama User</th>
                                        <th>Email</th>
                                        <th>Level Saat Ini</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($user['username']) ?></td>
                                        <td><?= esc($user['email']) ?></td>
                                        <td>
                                            <?php
                                            $current_level = array_filter($user_levels, function($ul) use ($user) {
                                                return $ul['id_user'] == $user['id_user'];
                                            });
                                            $level_name = 'Belum ada level';
                                            if (!empty($current_level)) {
                                                $level_id = reset($current_level)['id_level'];
                                                $level_data = array_filter($levels, function($l) use ($level_id) {
                                                    return $l['id_level'] == $level_id;
                                                });
                                                if (!empty($level_data)) {
                                                    $level_name = reset($level_data)['nama_level'];
                                                }
                                            }
                                            echo esc($level_name);
                                            ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" onclick="editUserLevel(<?= $user['id_user'] ?>)">
                                                <i class="bi bi-pencil"></i> Edit Level
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        </div>
                    <!-- Tab 4: Deleted Items -->
                    <div class="tab-pane fade" id="deleted" role="tabpanel" aria-labelledby="deleted-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Deleted Items</h5>
                            
                        </div>

                        <!-- Sub-tabs for Deleted Items -->
                        <ul class="nav nav-tabs" id="deletedItemsTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="deleted-forms-tab" data-bs-toggle="tab" data-bs-target="#deleted-forms" type="button" role="tab" aria-controls="deleted-forms" aria-selected="true">
                                    <i class="bi bi-file-earmark-x"></i> Deleted Forms
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="deleted-levels-tab" data-bs-toggle="tab" data-bs-target="#deleted-levels" type="button" role="tab" aria-controls="deleted-levels" aria-selected="false">
                                    <i class="bi bi-shield-x"></i> Deleted Levels
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="deleted-user-levels-tab" data-bs-toggle="tab" data-bs-target="#deleted-user-levels" type="button" role="tab" aria-controls="deleted-user-levels" aria-selected="false">
                                    <i class="bi bi-person-x"></i> Deleted User Levels
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content mt-3" id="deletedItemsTabContent">
                            <!-- Sub-tab 1: Deleted Forms -->
                            <div class="tab-pane fade show active" id="deleted-forms" role="tabpanel" aria-labelledby="deleted-forms-tab">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="table-deleted-forms">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Deskripsi</th>
                                                <th>Route</th>
                                                <th>Jenis Form</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                    <?php if (!empty($deleted_forms)): ?>
                                        <?php $no = 1; foreach ($deleted_forms as $form): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= esc($form['deskripsi']) ?></td>
                                            <td><?= esc($form['route']) ?></td>
                                            <td><?= esc($form['jenis_form']) ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-success" onclick="confirmRestoreForm(<?= $form['id_form'] ?>, '<?= esc($form['deskripsi']) ?>')">
                                                    <i class="bi bi-arrow-counterclockwise"></i> Restore
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="confirmPermanentDeleteForm(<?= $form['id_form'] ?>, '<?= esc($form['deskripsi']) ?>')">
                                                    <i class="bi bi-trash"></i> Delete Permanently
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No deleted forms found.</td>
                                        </tr>
                                    <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Sub-tab 2: Deleted Levels -->
                            <div class="tab-pane fade" id="deleted-levels" role="tabpanel" aria-labelledby="deleted-levels-tab">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="table-deleted-levels">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Level</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                    <?php if (!empty($deleted_levels)): ?>
                                        <?php $no = 1; foreach ($deleted_levels as $level): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= esc($level['nama_level']) ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-success" onclick="confirmRestoreLevel(<?= $level['id_level'] ?>, '<?= esc($level['nama_level']) ?>')">
                                                    <i class="bi bi-arrow-counterclockwise"></i> Restore
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="confirmPermanentDeleteLevel(<?= $level['id_level'] ?>, '<?= esc($level['nama_level']) ?>')">
                                                    <i class="bi bi-trash"></i> Delete Permanently
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No deleted levels found.</td>
                                        </tr>
                                    <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Sub-tab 3: Deleted User Levels -->
                            <div class="tab-pane fade" id="deleted-user-levels" role="tabpanel" aria-labelledby="deleted-user-levels-tab">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="table-deleted-user-levels">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>User</th>
                                                <th>Level</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                    <?php if (!empty($deleted_user_levels)): ?>
                                        <?php $no = 1; foreach ($deleted_user_levels as $user_level): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <?php
                                                $user = array_filter($users, function($u) use ($user_level) {
                                                    return $u['id_user'] == $user_level['id_user'];
                                                });
                                                $user_name = 'Unknown User';
                                                if (!empty($user)) {
                                                    $user_data = reset($user);
                                                    $user_name = esc($user_data['username']) . ' (' . esc($user_data['email']) . ')';
                                                }
                                                echo $user_name;
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                $level = array_filter($levels, function($l) use ($user_level) {
                                                    return $l['id_level'] == $user_level['id_level'];
                                                });
                                                $level_name = 'Unknown Level';
                                                if (!empty($level)) {
                                                    $level_data = reset($level);
                                                    $level_name = esc($level_data['nama_level']);
                                                }
                                                echo $level_name;
                                                ?>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-success" onclick="confirmRestoreUserLevel(<?= $user_level['id_hak_akses'] ?>, '<?= $user_name ?> - <?= $level_name ?>')">
                                                    <i class="bi bi-arrow-counterclockwise"></i> Restore
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="confirmPermanentDeleteUserLevel(<?= $user_level['id_hak_akses'] ?>, '<?= $user_name ?> - <?= $level_name ?>')">
                                                    <i class="bi bi-trash"></i> Delete Permanently
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">No deleted user level assignments found.</td>
                                        </tr>
                                    <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</section>

<!-- Modal for Assign Level -->
<div class="modal fade" id="assignModal" tabindex="-1" data-bs-backdrop="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Level ke User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('hak_akses/aksi_assign_user_level') ?>" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="id_user" class="form-label">Pilih User</label>
                        <select name="id_user" id="id_user" class="form-select" required>
                            <option value="">Pilih User</option>
                            <?php foreach ($users as $user): ?>
                            <option value="<?= $user['id_user'] ?>"><?= esc($user['username']) ?> (<?= esc($user['email']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="id_level" class="form-label">Pilih Level</label>
                        <select name="id_level" id="id_level" class="form-select" required>
                            <option value="">Pilih Level</option>
                            <?php foreach ($levels as $level): ?>
                            <option value="<?= $level['id_level'] ?>"><?= esc($level['nama_level']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Assign Level</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Edit Form -->
<div class="modal fade" id="editFormModal" tabindex="-1" data-bs-backdrop="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editFormForm" action="<?= base_url('hak_akses/aksi_edit_form') ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id_form" id="edit_id_form">
                    <div class="mb-3">
                        <label for="edit_deskripsi" class="form-label">Deskripsi Form</label>
                        <input type="text" id="edit_deskripsi" name="deskripsi" class="form-control" placeholder="Contoh: Data User" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_route" class="form-label">Route</label>
                        <input type="text" id="edit_route" name="route" class="form-control" placeholder="Contoh: user" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_icon" class="form-label">Icon</label>
                        <input type="text" id="edit_icon" name="icon" class="form-control" placeholder="Contoh: bi bi-person" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_jenis_form" class="form-label">Jenis Form</label>
                        <select id="edit_jenis_form" name="jenis_form" class="form-select" required>
                            <option value="">Pilih Jenis Form</option>
                            <option value="table">Table</option>
                            <option value="input">Input</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Edit Level -->
<div class="modal fade" id="editLevelModal" tabindex="-1" data-bs-backdrop="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Level & Permission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editLevelForm" action="<?= base_url('hak_akses/aksi_edit_level') ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id_level" id="edit_id_level">
                    <div class="mb-3">
                        <label for="edit_nama_level" class="form-label">Nama Level</label>
                        <input type="text" id="edit_nama_level" name="nama_level" class="form-control" placeholder="Contoh: Admin, Manager, Staff" required>
                    </div>
                    
                    <h6 class="mt-4">Assign Permissions</h6>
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
                            <tbody id="edit_permissions_tbody">
                                <!-- Will be populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Level & Simpan Permission</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#table-forms').DataTable();
    $('#table-levels').DataTable();
    $('#table-users').DataTable();
    $('#table-deleted-forms').DataTable();
    $('#table-deleted-levels').DataTable();
    $('#table-deleted-user-levels').DataTable();
});

function viewPermissions(levelId) {
    // AJAX call to get permissions
    $.get('<?= base_url('hak_akses/get_permissions_by_level') ?>/' + levelId, function(data) {
        let modalContent = `<div class="modal fade" id="permissionsModal" tabindex="-1" data-bs-backdrop="false" aria-labelledby="permissionsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="permissionsModalLabel">Permissions for Level: ${data.level_name}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        ${data.permissions.length > 0 ? `
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Form/Menu</th>
                                            <th>Can Read</th>
                                            <th>Can Create</th>
                                            <th>Can Approve</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${data.permissions.map(perm => `
                                            <tr>
                                                <td>${perm.deskripsi}</td>
                                                <td><span class="badge ${perm.can_read == 1 ? 'bg-success' : 'bg-danger'}">${perm.can_read == 1 ? 'Yes' : 'No'}</span></td>
                                                <td><span class="badge ${perm.can_create == 1 ? 'bg-success' : 'bg-danger'}">${perm.can_create == 1 ? 'Yes' : 'No'}</span></td>
                                                <td><span class="badge ${perm.can_approve == 1 ? 'bg-success' : 'bg-danger'}">${perm.can_approve == 1 ? 'Yes' : 'No'}</span></td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        ` : '<p class="text-muted">No permissions assigned to this level.</p>'}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>`;

        // Remove existing modal if present
        $('#permissionsModal').remove();
        // Append new modal to body
        $('body').append(modalContent);
        // Show the modal
        $('#permissionsModal').modal('show');
    });
}

function editUserLevel(userId) {
    // Get current level and populate modal
    $.get('<?= base_url('hak_akses/get_user_level') ?>/' + userId, function(data) {
        $('#id_user').val(userId);
        $('#id_level').val(data ? data.id_level : '');
        $('#assignModal').modal('show');
    });
}

function editForm(formId) {
    // Get form data and populate modal
    $.get('<?= base_url('hak_akses/get_form_data') ?>/' + formId, function(data) {
        $('#edit_id_form').val(data.id_form);
        $('#edit_deskripsi').val(data.deskripsi);
        $('#edit_route').val(data.route);
        $('#edit_icon').val(data.icon);
        $('#edit_jenis_form').val(data.jenis_form);
        $('#editFormModal').modal('show');
    }).fail(function() {
        // Fallback: find form data from the table
        const row = $(`button[onclick="editForm(${formId})"]`).closest('tr');
        const cells = row.find('td');
        $('#edit_id_form').val(formId);
        $('#edit_deskripsi').val(cells.eq(2).text().trim());
        $('#edit_route').val(cells.eq(3).text().trim());
        $('#edit_jenis_form').val(cells.eq(4).text().trim());
        $('#editFormModal').modal('show');
    });
}

function editLevel(levelId) {
    // Get level data and populate modal
    $.get('<?= base_url('hak_akses/get_level_data') ?>/' + levelId, function(data) {
        $('#edit_id_level').val(data.id_level);
        $('#edit_nama_level').val(data.nama_level);
        
        // Populate permissions table
        const tbody = $('#edit_permissions_tbody');
        tbody.empty();
        
        // Get all forms
        $.get('<?= base_url('hak_akses/get_all_forms') ?>', function(forms) {
            forms.forEach(form => {
                const existingPermission = data.permissions.find(p => p.id_form == form.id_form);
                const isChecked = existingPermission ? 'checked' : '';
                const canRead = existingPermission && existingPermission.can_read == 1 ? 'checked' : '';
                const canCreate = existingPermission && existingPermission.can_create == 1 ? 'checked' : '';
                const canApprove = existingPermission && existingPermission.can_approve == 1 ? 'checked' : '';
                
                const row = `
                    <tr>
                        <td>
                            <input type="checkbox" name="permissions[${form.id_form}][selected]" ${isChecked}>
                        </td>
                        <td>${form.deskripsi}</td>
                        <td>
                            <input type="checkbox" name="permissions[${form.id_form}][can_read]" ${canRead} ${form.jenis_form == 'table' ? '' : 'disabled'}>
                        </td>
                        <td>
                            <input type="checkbox" name="permissions[${form.id_form}][can_create]" ${canCreate} ${form.jenis_form == 'table' ? '' : 'disabled'}>
                        </td>
                        <td>
                            <input type="checkbox" name="permissions[${form.id_form}][can_approve]" ${canApprove} ${form.jenis_form == 'table' ? '' : 'disabled'}>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
        });
        
        $('#editLevelModal').modal('show');
    }).fail(function() {
        alert('Error loading level data. Please try again.');
    });
}

function confirmDeleteForm(formId, formName) {
    if (confirm('Apakah Anda yakin ingin menghapus form "' + formName + '"?')) {
        window.location.href = '<?= base_url('hak_akses/aksi_delete_form') ?>/' + formId;
    }
}

function confirmDeleteLevel(levelId, levelName) {
    if (confirm('Apakah Anda yakin ingin menghapus level "' + levelName + '"?')) {
        window.location.href = '<?= base_url('hak_akses/aksi_delete_level') ?>/' + levelId;
    }
}

function confirmRestoreForm(formId, formName) {
    if (confirm('Apakah Anda yakin ingin merestore form "' + formName + '"?')) {
        window.location.href = '<?= base_url('hak_akses/aksi_restore_form') ?>/' + formId;
    }
}

function confirmRestoreLevel(levelId, levelName) {
    if (confirm('Apakah Anda yakin ingin merestore level "' + levelName + '"?')) {
        window.location.href = '<?= base_url('hak_akses/aksi_restore_level') ?>/' + levelId;
    }
}

function confirmRestoreUserLevel(idHakAkses, assignmentName) {
    if (confirm('Apakah Anda yakin ingin merestore assignment "' + assignmentName + '"?')) {
        window.location.href = '<?= base_url('hak_akses/aksi_restore_user_level') ?>/' + idHakAkses;
    }
}

function confirmPermanentDeleteForm(formId, formName) {
    if (confirm('Apakah Anda yakin ingin menghapus permanen form "' + formName + '"? Tindakan ini tidak dapat dibatalkan.')) {
        window.location.href = '<?= base_url('hak_akses/aksi_permanent_delete_form') ?>/' + formId;
    }
}

function confirmPermanentDeleteLevel(levelId, levelName) {
    if (confirm('Apakah Anda yakin ingin menghapus permanen level "' + levelName + '"? Tindakan ini tidak dapat dibatalkan.')) {
        window.location.href = '<?= base_url('hak_akses/aksi_permanent_delete_level') ?>/' + levelId;
    }
}

function confirmPermanentDeleteUserLevel(idHakAkses, assignmentName) {
    if (confirm('Apakah Anda yakin ingin menghapus permanen assignment "' + assignmentName + '"? Tindakan ini tidak dapat dibatalkan.')) {
        window.location.href = '<?= base_url('hak_akses/aksi_permanent_delete_user_level') ?>/' + idHakAkses;
    }
}
</script>
