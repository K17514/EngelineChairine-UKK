<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">
        
        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Edit Web Identity</h3>
        
        <form action="<?= base_url('/update_setting') ?>" method="post" enctype="multipart/form-data">
          
          <?php if (session()->getFlashdata('successprofil')): ?>
            <div class="alert alert-success">
              <?= session()->getFlashdata('successprofil') ?>
            </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
              <?= session()->getFlashdata('error') ?>
            </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('warning')): ?>
            <div class="alert alert-warning">
              <?= session()->getFlashdata('warning') ?>
            </div>
          <?php endif; ?>

          <div class="row">
            <!-- Left Column - Web Identity -->
            <div class="col-md-6">
              <div class="card h-100" style="border: 1px solid #8F7A6E; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <div class="card-body">
                  <h4 class="card-title mb-4" style="color: #292F36; font-weight: bold;">
                    <i class="fa fa-cog me-2"></i>Web Identity
                  </h4>
                  
        
                  <div class="text-center mb-4">
                    <img src="<?= base_url('images/' . ($child['logo'] ?? 'default.png')) ?>" alt="Logo" class="rounded-circle" width="100" height="100" style="object-fit: cover; border: 3px solid #8F7A6E;">
                  </div>

                  <div class="mb-3">
                    <label for="profileImage" class="form-label" style="font-weight: 500; color: #292F36;">Change Logo</label>
                    <input type="file" name="profile_image" id="profileImage" accept="images/" class="form-control" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem;">
                    <small class="text-muted">Leave empty to keep current logo.</small>
                  </div>

                  <div class="mb-3">
                    <label for="fullName" class="form-label" style="font-weight: 500; color: #292F36;">Web Title</label>
                    <input type="text" name="fullName" id="fullName" value="<?= $child['title'] ?? '' ?>" class="form-control" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem;">
                  </div>
             
                  
           
                  <div class="mb-3">
                    <label for="autentikasi" class="form-label" style="font-weight: 500; color: #292F36;">Autentikasi</label>
                    <input type="password" name="autentikasi" id="autentikasi" value="<?= isset($child['autentikasi_display']) ? $child['autentikasi_display'] : '' ?>" class="form-control" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem;" placeholder="Enter new authentication value">
                    <small class="text-muted">Enter new value to change authentication. Leave empty to keep current value.</small>
                  </div>

                  <input type="hidden" name="id_detail" value="<?= $child['id_detail'] ?? 1 ?>">

                  <div class="d-flex justify-content-start mt-3">
                    <button type="submit" class="btn" style="background-color: #64BDB9; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600;">Save Changes</button>
                    <button type="reset" class="btn ms-2" style="background-color: #8F7A6E; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px;">Reset</button>
                  </div>
        
                </div>
              </div>
            </div>

            <!-- Right Column - Database Management -->
            <div class="col-md-6">
              <div class="card h-100" style="border: 1px solid #8F7A6E; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <div class="card-body">
                  <h4 class="card-title mb-4" style="color: #292F36; font-weight: bold;">
                    <i class="fa fa-database me-2"></i>Database Management
                  </h4>
                  
                  <div class="mb-4">
                    <label class="form-label" style="font-weight: 500; color: #292F36;">
                      <i class="fa fa-download me-2"></i>Database Backup
                    </label>
                    <div class="d-flex flex-column gap-2">
                      <button type="button" onclick="backupDatabase()" class="btn btn-info w-100" style="background-color: #64BDB9; border: none; padding: 0.8rem; border-radius: 6px; font-weight: 600; color: white">
                        <i class="fa fa-download me-2"></i> Backup Database
                      </button>
                      <small class="text-muted">Download complete database backup as SQL file. Includes all tables and data.</small>
                    </div>
                  </div>

                  <!-- Database Import Section -->
                  <div class="mb-4">
                    <label class="form-label" style="font-weight: 500; color: #292F36;">
                      <i class="fa fa-upload me-2"></i>Database Import
                    </label>
                    <div class="d-flex flex-column gap-2">
                      <input type="file" name="database_file" accept=".sql" class="form-control mb-2" id="importFile" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem;">
                      <button type="button" onclick="submitImportForm()" class="btn btn-warning w-100" style="background-color: #edb047; border: none; padding: 0.8rem; border-radius: 6px; font-weight: 600; color: white">
                        <i class="fa fa-upload me-2"></i> Import Database
                      </button>
                      <small class="text-danger"><strong>⚠️ DANGER:</strong> This will completely overwrite your current database. Make sure you have a backup first!</small>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-start mt-4">
            <a type="button" class="btn" style="background-color: #8F7A6E; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px;" href="<?=base_url('home/')?>">Back</a>
          </div>

        </form>
        
        <!-- Hidden import form outside the main form -->
        <form id="importForm" action="<?= base_url('import_database') ?>" method="post" enctype="multipart/form-data" style="display: none;">
          <?= csrf_field() ?>
        </form>
        
      </div>
    </div>
  </div>
</section>

<script>
function backupDatabase() {
    if (confirm('Are you sure you want to create a database backup? This may take a moment depending on your database size.')) {
        // Show loading state
        event.target.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i> Creating Backup...';
        event.target.disabled = true;
        
        // Create and trigger download
        window.location.href = '<?= base_url('backup_database') ?>';
        
        // Reset button after a delay
        setTimeout(() => {
            event.target.innerHTML = '<i class="fa fa-download me-2"></i> Backup Database';
            event.target.disabled = false;
        }, 3000);
    }
}

function submitImportForm() {
    const fileInput = document.getElementById('importFile');
    const importForm = document.getElementById('importForm');
    
    if (!fileInput.files.length) {
        alert('Please select a SQL file to import.');
        return;
    }
    
    if (!confirm('WARNING: This will overwrite your current database. Are you absolutely sure you want to continue?')) {
        return;
    }
    
    // Copy file to hidden form
    const fileInputClone = document.createElement('input');
    fileInputClone.type = 'file';
    fileInputClone.name = 'database_file';
    fileInputClone.files = fileInput.files;
    
    // Clear and add to hidden form
    importForm.innerHTML = '';
    importForm.appendChild(fileInputClone);
    
    // Add CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '<?= csrf_token() ?>';
    csrfInput.value = '<?= csrf_hash() ?>';
    importForm.appendChild(csrfInput);
    
    // Submit form
    importForm.submit();
}
</script>
