<div class="welcome-dashboard">
  <!-- Background with overlay -->
  <div class="background-overlay"></div>
  
  <!-- Welcome Section -->
  <div class="welcome-content">
    <div class="row justify-content-center align-items-center min-vh-100">
      <div class="col-lg-8 text-center text-white">
        <div class="welcome-card">
          <h1 class="fw-bold mb-4 display-4">Selamat Datang, <?= isset($user['nama']) ? htmlspecialchars($user['nama']) : session()->get('username') ?></h1>
          <p class="lead mb-4">Di Sistem Manajemen Parkir One Batam Mall</p>
          <div class="d-flex justify-content-center gap-3 mb-5">
            <span class="badge bg-white text-info fs-6 px-3 py-2">
              <i class="fas fa-user me-2"></i><?= session()->get('username') ?>
            </span>
            <span class="badge bg-white text-info fs-6 px-3 py-2">
              <i class="fas fa-id-badge me-2"></i><?= $level_name ?>
            </span>
          </div>
          
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.welcome-dashboard {
  position: relative;
  min-height: 100vh;
  overflow: hidden;
  text-align: center;
}

.background-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: url('images/26158.jpg') center/cover no-repeat;
}

.background-overlay::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, rgba(192, 173, 139, 0.85) 0%, rgba(170, 158, 126, 0.75) 50%, rgba(133, 123, 95, 0.85) 100%);
  backdrop-filter: blur(3px);
}

.welcome-content {
  position: relative;
  z-index: 10;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
}

.welcome-card {
  animation: fadeInUp 0.8s ease-out;
}

.action-card {
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 15px;
  transition: all 0.3s ease;
  text-decoration: none;
  color: white;
  height: 100%;
  text-align: center;
}

.action-card:hover {
  background: rgba(255, 255, 255, 0.2) !important;
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  color: white;
}

.action-card:hover h6 {
  color: white;
}

.action-card:hover i {
  transform: scale(1.1);
}

.action-card i {
  transition: transform 0.3s ease;
  color: rgba(255, 255, 255, 0.9);
}

.action-card h6 {
  color: rgba(255, 255, 255, 0.9);
  transition: color 0.3s ease;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.display-4 {
  font-size: 3.2rem;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.badge {
  border-radius: 50px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.lead {
  font-size: 1.3rem;
  color: white;
}
</style>
