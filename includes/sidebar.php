<?php
$currentPage = preg_replace('/\.php$/', '', basename($_SERVER['PHP_SELF']));

function isActive($page): string {
    global $currentPage;
    $cleanPage = preg_replace('/\.php$/', '', $page);
    return $currentPage === $cleanPage ? 'active' : '';
}
?>


<aside class="app-sidebar" id="appSidebar">
  <div class="brand-logo-wrap">
    <div class="brand-icon">
      <img src="assets/img/LOGO-BPBD.png" alt="BPBD" onerror="this.style.display='none';this.nextElementSibling.style.display='grid';">
      <i class="bi bi-shield-exclamation" style="display:none"></i>
    </div>
    <div class="brand-text">
      BPBD
      <small>Kabupaten Minahasa</small>
    </div>
  </div>

  <ul class="nav-list">
    <li class="nav-item">
      <a href="dashboard" class="nav-link <?php echo isActive('dashboard.php'); ?>">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
      </a>
    </li>
    <li class="nav-item">
      <a href="kriteria" class="nav-link <?php echo isActive('kriteria.php'); ?>">
        <i class="bi bi-list-check"></i>
        <span>Data Kriteria</span>
      </a>
    </li>
    <li class="nav-item">
      <a href="input_ahp" class="nav-link <?php echo isActive('input_ahp.php'); ?>">
        <i class="bi bi-diagram-3"></i>
        <span>Perbandingan Berpasangan (AHP)</span>
      </a>
    </li>
    <li class="nav-item">
      <a href="input_nilai" class="nav-link <?php echo isActive('input_nilai.php'); ?>">
        <i class="bi bi-clipboard-check"></i>
        <span>Penilaian Alternatif</span>
      </a>
    </li>
    <li class="nav-item">
      <a href="hasil" class="nav-link <?php echo isActive('hasil.php'); ?>">
        <i class="bi bi-bar-chart-line"></i>
        <span>Hasil & Ranking (TOPSIS)</span>
      </a>
    </li>
    <li class="nav-item">
      <a href="logistik" class="nav-link <?php echo isActive('logistik.php'); ?>">
        <i class="bi bi-truck"></i>
        <span>Data Logistik</span>
      </a>
    </li>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <li class="nav-item">
      <a href="users" class="nav-link <?php echo isActive('users.php'); ?>">
        <i class="bi bi-people"></i>
        <span>Manajemen User</span>
      </a>
    </li>
    <?php endif; ?>
  </ul>

  <div class="sidebar-footer">
    <a href="logout" class="nav-link">
      <i class="bi bi-box-arrow-right"></i>
      <span>Logout</span>
    </a>
  </div>
  <div class="sidebar-overlay" id="sidebarOverlay"></div>
</aside>
