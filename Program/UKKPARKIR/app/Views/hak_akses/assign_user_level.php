<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color:#E0DBD8;">
    <div class="container">
        <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
            <div class="custom-block d-flex flex-column" style="background-color:#FAF5F1; border-radius:16px; box-shadow:0 4px 10px rgba(0,0,0,0.1); padding: 2rem;">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 style="color: #292F36; font-weight: bold;">Assign Level ke User</h3>
                        <p class="text-subtitle text-muted mb-0">Tetapkan level akses untuk setiap pengguna</p>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?= base_url('hak_akses') ?>">Hak Akses</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Assign Level</li>
                        </ol>
                    </nav>
                </div>
                <form class="form form-horizontal" action="<?= base_url('hak_akses/aksi_assign_user_level') ?>" method="post">
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="id_user">Pilih User</label>
                                <div class="form-group">
                                    <select id="id_user" name="id_user" class="form-select" required>
                                        <option value="">Pilih User</option>
                                        <?php foreach ($users as $user): ?>
                                        <option value="<?= $user['id_user'] ?>"><?= esc($user['username']) ?> (<?= esc($user['email']) ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="id_level">Pilih Level</label>
                                <div class="form-group">
                                    <select id="id_level" name="id_level" class="form-select" required>
                                        <option value="">Pilih Level</option>
                                        <?php foreach ($levels as $level): ?>
                                        <option value="<?= $level['id_level'] ?>"><?= esc($level['nama_level']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-1 mb-1">Assign Level</button>
                                <a href="<?= base_url('hak_akses') ?>" class="btn btn-light-secondary me-1 mb-1">Batal</a>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Current Assignments Table -->
                <div class="card mt-4" style="border-radius: 10px; border: none; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <div class="card-header" style="background-color: #64BDB9; color: white; border-radius: 10px 10px 0 0;">
                        <h5 class="mb-0 text-white"><i class="bi bi-people-fill"></i> Daftar User & Level Saat Ini</h5>
                    </div>
                    <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-user-levels">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama User</th>
                                <th>Email</th>
                                <th>Level</th>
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
                                    // Find current level for this user
                                    $current_level = null;
                                    foreach ($user_levels ?? [] as $ul) {
                                        if ($ul['id_user'] == $user['id_user']) {
                                            $current_level = $ul;
                                            break;
                                        }
                                    }

                                    if ($current_level) {
                                        // Find level name
                                        foreach ($levels as $level) {
                                            if ($level['id_level'] == $current_level['id_level']) {
                                                echo esc($level['nama_level']);
                                                break;
                                            }
                                        }
                                    } else {
                                        echo '<span class="badge bg-warning">Belum ada level</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editAssignment(<?= $user['id_user'] ?>)">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    $('#table-user-levels').DataTable();
});

function editAssignment(userId) {
    // Get current level for user and populate form
    $.get('<?= base_url('hak_akses/get_user_level') ?>/' + userId, function(data) {
        $('#id_user').val(userId);
        $('#id_level').val(data ? data.id_level : '');
        // Scroll to form
        $('html, body').animate({
            scrollTop: $('.card').first().offset().top
        }, 500);
    });
}
</script>
