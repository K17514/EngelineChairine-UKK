<div id="nav-bar">
    <input id="nav-toggle" type="checkbox" />
    <div id="nav-header">
        <a id="nav-title">ONE | PARK</a>
        <label for="nav-toggle"><span id="nav-toggle-burger"></span></label>
        <hr />
    </div>
    <div id="nav-content">

        <?php 
        // Dynamic menu based on user level using M_group_form model
        $user_level = session()->get('level');
        if ($user_level) {
            $groupFormModel = new \App\Models\M_group_form();
            $accessibleForms = $groupFormModel->getFormsByLevel($user_level);
            
            foreach ($accessibleForms as $form) {
                ?>
                <a class="nav-button" href="<?= base_url($form['route']); ?>">
                    <i class="<?= $form['icon'] ?>"></i><span><?= $form['deskripsi'] ?></span>
                </a>
                <?php
            }
        }
        ?>

        <!-- <?php if (session()->get('level') == 1): ?>
            <a class="nav-button" href="<?= base_url('/log-activity'); ?>">
                <i class="fas fa-history"></i><span>Activity Logs</span>
            </a>
        <?php endif; ?>
        
        <a class="nav-button" href="<?= base_url('/my-logs'); ?>">
            <i class="fas fa-user-clock"></i><span>My Logs</span>
        </a> -->

        <div id="nav-content-highlight"></div>
    </div>
    <input id="nav-footer-toggle" type="checkbox" />
    <div id="nav-footer">
        <div class="ms-4">
            <div id="google_translate_element"></div> <!-- Auto-Translate Dropdown -->
        </div>
    </div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        document.getElementById('nav-toggle').checked = true; // Collapse by default
    });
</script>