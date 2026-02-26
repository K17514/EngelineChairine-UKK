
<section class="latest-podcast-section d-flex align-items-center justify-content-center pb-5" id="section_2" style="padding-top: 100px; background-color:#E0DBD8;">
    <div class="container">
        <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
            <div class="custom-block d-flex flex-column" style="background-color:#FAF5F1; border-radius:16px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">

                <ul class="nav nav-tabs mb-4" id="inputTabs" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="user-tab" data-bs-toggle="tab" data-bs-target="#user-table" type="button" role="tab" >Tabel User</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="kendaraan-tab" data-bs-toggle="tab" data-bs-target="#kendaraan-table" type="button" role="tab" >Tabel Kendaraan</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tarif-tab" data-bs-toggle="tab" data-bs-target="#tarif-table" type="button" role="tab" >Tabel Tarif</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="area-parkir-tab" data-bs-toggle="tab" data-bs-target="#area-parkir-table" type="button" role="tab" >Tabel Area Parkir</button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="inputTabsContent">


                <!-- user Table -->
                <div class="tab-pane fade show active" id="user-table" role="tabpanel">
                    <a href="<?= base_url('/formdata')?>" class="btn btn-success mb-3" style="align-self: flex-start; background-color:#292F36; border:none;">
                        <i class="fa fa-user-plus me-1"></i> + Tambah User
                    </a>            
                    <table id="userTable" class="table table-hover datatable" style="background-color: #ffffff; border-radius: 10px; overflow: hidden;">
                        <thead style="background-color:#64BDB9; color:#ffffff;">
                            <tr>
                                <th>No<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search No"></th>
                                <th>Username<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Username"></th>
                                <th>Nama Lengkap<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Nama"></th>
                                <th>Email<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Email"></th>
                                <th>Level<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Level"></th>
                                
                                    <th>Aksi</th>
                         
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ms = 1;
                            foreach ($user as $key => $value) {
                                ?>
                                <tr style="background-color: white;" onmouseover="this.style.backgroundColor='darkwhite'; this.style.color='black';" onmouseout="this.style.backgroundColor='white'; this.style.color='';">
                                    <td><?= $ms++ ?></td>
                                    <td><?= $value['username'] ?></td>
                                    <td><?= isset($value['nama_lengkap']) ? htmlspecialchars($value['nama_lengkap']) : '-' ?></td>
                                        <td><?= $value['email'] ?></td>
                                        <td><?= isset($value['nama_level']) ? htmlspecialchars($value['nama_level']) : 'Unknown' ?></td>
                                    
                                            <td>
                                                <a href="<?= base_url('/edituser/' . $value['id_user']) ?>" class="btn btn-warning btn-sm" style="background-color:#edb047; border:none;">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a class="btn btn-danger btn-sm delete-btn" href="<?= base_url('deleteuser/' . $value['id_user']) ?>" style="background-color:#8F7A6E; border:none;" onclick="return confirm('Are you sure?');">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>

                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>



                    <!-- kendaraan Table -->
                    <div class="tab-pane fade " id="kendaraan-table" role="tabpanel">
                        <a href="<?= base_url('/formdata')?>" class="btn btn-success mb-3" style="align-self: flex-start; background-color:#292F36; border:none;">
                            <i class="fa fa-car me-1"></i> + Tambah Kendaraan
                        </a>    
                        <table id="kendaraanTable" class="table table-hover datatable" style="background-color: #ffffff; border-radius: 10px; overflow: hidden;">
                            <thead style="background-color:#64BDB9; color:#ffffff;">
                                <tr>
                                    <th>No<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search No"></th>
                                    <th>Plat Nomor<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Plat"></th>
                                    <th>Jenis Kendaraan<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Jenis"></th>
                                    <th>Warna<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Warna"></th>
                                    <th>Pemilik<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Pemilik"></th>
                                
                                        <th>Aksi</th>
                        
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ms = 1;
                                if (isset($kendaraan) && $kendaraan):
                                    foreach ($kendaraan as $key => $value) {
                                ?>
                                    <tr style="background-color: white;" onmouseover="this.style.backgroundColor='darkwhite'; this.style.color='black';" onmouseout="this.style.backgroundColor='white'; this.style.color='';">
                                        <td><?= $ms++ ?></td>
                                        <td><?= $value['plat_nomor'] ?></td>
                                        <td><?= ucfirst($value['jenis_kendaraan']) ?></td>
                                        <td><?= $value['warna'] ?></td>
                                        <td><?= $value['pemilik'] ?></td>
                                    
                                            <td>
                                                <a href="<?= base_url('/kendaraan/edit/' . $value['id_kendaraan']) ?>" class="btn btn-warning btn-sm" style="background-color:#edb047; border:none;">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a class="btn btn-danger btn-sm delete-btn" href="<?= base_url('kendaraan/delete/' . $value['id_kendaraan']) ?>" style="background-color:#8F7A6E; border:none;" onclick="return confirm('Are you sure?');">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                        
                                    </tr>
                                <?php 
                                    }
                                else:
                                ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Data kendaraan tidak tersedia</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- tarif Table -->
                    <div class="tab-pane fade " id="tarif-table" role="tabpanel">
                        <a href="<?= base_url('/formdata')?>" class="btn btn-success mb-3" style="align-self: flex-start; background-color:#292F36; border:none;">
                            <i class="fa fa-money me-1"></i> + Tambah Tarif
                        </a>    
                        <table id="tarifTable" class="table table-hover datatable" style="background-color: #ffffff; border-radius: 10px; overflow: hidden;">
                            <thead style="background-color:#64BDB9; color:#ffffff;">
                                <tr>
                                    <th>No<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search No"></th>
                                    <th>Jenis Kendaraan<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Jenis"></th>
                                    <th>Tarif per Jam<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Tarif"></th>
                                
                                        <th>Aksi</th>
                          
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ms = 1;
                                if (isset($tarif) && $tarif):
                                    foreach ($tarif as $key => $value) {
                                ?>
                                    <tr style="background-color: white;" onmouseover="this.style.backgroundColor='darkwhite'; this.style.color='black';" onmouseout="this.style.backgroundColor='white'; this.style.color='';">
                                        <td><?= $ms++ ?></td>
                                        <td><?= ucfirst($value['jenis_kendaraan']) ?></td>
                                        <td>Rp <?= number_format($value['tarif_per_jam'], 0, ',', '.') ?></td>
                                    
                                            <td>
                                                <a href="<?= base_url('/tarif/edit/' . $value['id_tarif']) ?>" class="btn btn-warning btn-sm" style="background-color:#edb047; border:none;">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a class="btn btn-danger btn-sm delete-btn" href="<?= base_url('tarif/delete/' . $value['id_tarif']) ?>" style="background-color:#8F7A6E; border:none;" onclick="return confirm('Are you sure?');">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                            
                                    </tr>
                                <?php 
                                    }
                                else:
                                ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Data tarif tidak tersedia</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- area parkir Table -->
                    <div class="tab-pane fade " id="area-parkir-table" role="tabpanel">
                        <a href="<?= base_url('/formdata')?>" class="btn btn-success mb-3" style="align-self: flex-start; background-color:#292F36; border:none;">
                            <i class="fa fa-map me-1"></i> + Tambah Area Parkir
                        </a>    
                        <table id="areaParkirTable" class="table table-hover datatable" style="background-color: #ffffff; border-radius: 10px; overflow: hidden;">
                            <thead style="background-color:#64BDB9; color:#ffffff;">
                                <tr>
                                    <th>No<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search No"></th>
                                    <th>Nama Area<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Nama"></th>
                                    <th>Kapasitas<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Kapasitas"></th>
                                    <th>Terisi<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Terisi"></th>
                                    <th>Tersedia<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Tersedia"></th>
                                    <th>Status<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Status"></th>
                                
                                        <th>Aksi</th>
                          
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ms = 1;
                                if (isset($area_parkir) && $area_parkir):
                                    foreach ($area_parkir as $key => $value) {
                                        $tersedia = $value['kapasitas'] - $value['terisi'];
                                        $persentase = $value['kapasitas'] > 0 ? round(($value['terisi'] / $value['kapasitas']) * 100, 2) : 0;
                                ?>
                                    <tr style="background-color: white;" onmouseover="this.style.backgroundColor='darkwhite'; this.style.color='black';" onmouseout="this.style.backgroundColor='white'; this.style.color='';">
                                        <td><?= $ms++ ?></td>
                                        <td><?= $value['nama_area'] ?></td>
                                        <td><?= $value['kapasitas'] ?></td>
                                        <td><?= $value['terisi'] ?></td>
                                        <td><?= $tersedia ?></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-<?php echo ($persentase >= 80) ? 'danger' : (($persentase >= 50) ? 'warning' : 'success'); ?>" 
                                                     role="progressbar" 
                                                     style="width: <?= $persentase ?>%" 
                                                     aria-valuenow="<?= $persentase ?>" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    <?= $persentase ?>%
                                                </div>
                                            </div>
                                        </td>
                                    
                                            <td>
                                                <a href="<?= base_url('/area-parkir/edit/' . $value['id_area']) ?>" class="btn btn-warning btn-sm" style="background-color:#edb047; border:none;">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a class="btn btn-danger btn-sm delete-btn" href="<?= base_url('area-parkir/delete/' . $value['id_area']) ?>" style="background-color:#8F7A6E; border:none;" onclick="return confirm('Are you sure?');">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                        
                                    </tr>
                                <?php 
                                    }
                                else:
                                ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Data area parkir tidak tersedia</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>



                </div>
            </div>
        </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="<?= base_url('js/bootstrap.bundle.min.js'); ?>"></script>

<script>
$(document).ready(function () {
 
    function initDataTable(tableId) {
        var table = $(tableId).DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            ordering: true,
            searching: true
        });

        // Column search
        $(tableId + ' thead th').each(function (index) {
            var title = $(this).text().trim();
            if (title !== 'Aksi') {
                $(this).html(
                    title +
                    '<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search ' +
                    title +
                    '" />'
                );
            }
        });

        table.columns().every(function () {
            var that = this;
            $('input', this.header()).on('keyup change', function () {
                if (that.search() !== this.value) {
                    that.search(this.value).draw();
                }
            });
        });
    }

    // INIT ALL TABLES
    initDataTable('#userTable');
    initDataTable('#kendaraanTable');
    initDataTable('#tarifTable');
    initDataTable('#areaParkirTable');

});
</script>


</body>

</html>