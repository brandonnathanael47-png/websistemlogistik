<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();
$pageTitle = 'Dashboard';

$userId = (int)($_SESSION['user_id'] ?? 0);
$totalLokasi = (int)Database::getInstance()->prepare("SELECT COUNT(*) FROM alternatif WHERE user_id = ?")->execute([$userId]) ? Database::getInstance()->query("SELECT COUNT(*) FROM alternatif WHERE user_id = $userId")->fetchColumn() : 0;
$totalLogistik = (int)Database::getInstance()->prepare("SELECT COUNT(*) FROM kriteria WHERE user_id = ?")->execute([$userId]) ? Database::getInstance()->query("SELECT COUNT(*) FROM kriteria WHERE user_id = $userId")->fetchColumn() : 0;
$adaPenilaian = (int)Database::getInstance()->prepare("SELECT COUNT(*) FROM nilai_alternatif WHERE user_id = ?")->execute([$userId]) ? Database::getInstance()->query("SELECT COUNT(*) FROM nilai_alternatif WHERE user_id = $userId")->fetchColumn() : 0;
$adaPerhitungan = (int)Database::getInstance()->prepare("SELECT COUNT(*) FROM hasil_ranking WHERE user_id = ?")->execute([$userId]) ? Database::getInstance()->query("SELECT COUNT(*) FROM hasil_ranking WHERE user_id = $userId")->fetchColumn() : 0;

$topRanking = [];
if ($adaPerhitungan > 0) {
    $stmt = Database::getInstance()->prepare("
        SELECT a.nama_alternatif, r.nilai_preferensi, r.ranking
        FROM hasil_ranking r
        JOIN alternatif a ON r.id_alternatif = a.id_alternatif
        WHERE r.user_id = ?
        ORDER BY r.ranking ASC
        LIMIT 5
    ");
    $stmt->execute([$userId]);
    $topRanking = $stmt->fetchAll();
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
  <?php include '../includes/topbar.php'; ?>
  <div class="container-fluid p-3 p-md-4" style="position:relative;z-index:1;">

    <!-- Page Header -->
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h2 class="fw-bold mb-1" style="color:#f1f5f9;">Dashboard</h2>
        <p style="color:#64748b;margin:0;">Kelola lokasi, kriteria, penilaian, dan lihat ranking prioritas lokasi.</p>
      </div>
      <div style="background:linear-gradient(135deg,rgba(59,130,246,0.2),rgba(6,182,212,0.15));border:1px solid rgba(59,130,246,0.25);color:#e0f2fe;padding:8px 18px;border-radius:9999px;font-weight:700;font-size:13px;text-shadow:0 0 8px rgba(59,130,246,0.5);">
        <i class="bi bi-shield-check me-1"></i>
        <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>
      </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-3 g-md-4 mb-4">
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="stat-icon"><i class="bi bi-geo-alt"></i></div>
            <span class="stat-label">Lokasi</span>
          </div>
          <div class="stat-value"><?php echo $totalLokasi; ?></div>
          <p style="color:#64748b;font-size:13px;margin:10px 0 0;">Total lokasi terdampak.</p>
          <a href="alternatif" class="btn btn-sm btn-primary mt-2" style="font-size:12px;">Kelola Lokasi</a>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-green">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="stat-icon green"><i class="bi bi-truck"></i></div>
            <span class="stat-label">Kriteria</span>
          </div>
          <div class="stat-value"><?php echo $totalLogistik; ?></div>
          <p style="color:#64748b;font-size:13px;margin:10px 0 0;">Total jenis kriteria penilaian.</p>
          <a href="kriteria" class="btn btn-sm btn-primary mt-2" style="font-size:12px;">Data Kriteria</a>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-purple">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="stat-icon purple"><i class="bi bi-clipboard-check"></i></div>
            <span class="stat-label">Penilaian</span>
          </div>
          <div class="stat-value"><?php echo $adaPenilaian > 0 ? 'Siap' : 'Belum'; ?></div>
          <p style="color:#64748b;font-size:13px;margin:10px 0 0;">Data penilaian lokasi.</p>
          <a href="input_nilai" class="btn btn-sm btn-primary mt-2" style="font-size:12px;">Input Penilaian</a>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-orange">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="stat-icon orange"><i class="bi bi-bar-chart-line"></i></div>
            <span class="stat-label">TOPSIS</span>
          </div>
          <div class="stat-value"><?php echo $adaPerhitungan > 0 ? 'Siap' : 'Belum'; ?></div>
          <p style="color:#64748b;font-size:13px;margin:10px 0 0;">Hasil prioritas lokasi.</p>
          <a href="hasil" class="btn btn-sm btn-primary mt-2" style="font-size:12px;">Lihat Hasil</a>
        </div>
      </div>
    </div>

    <!-- Menu Cepat + Ringkasan -->
    <div class="row g-3 g-md-4">
      <div class="col-12 col-lg-6">
        <div class="modern-card">
          <h5 style="font-weight:700;color:#f1f5f9;margin-bottom:16px;font-size:16px;">Menu Cepat</h5>
          <div class="row g-2">
            <div class="col-12 col-sm-6">
              <a href="kriteria" class="quick-action warning"><i class="bi bi-list-check"></i><span>Data Kriteria</span></a>
            </div>
            <div class="col-12 col-sm-6">
              <a href="input_ahp" class="quick-action success"><i class="bi bi-diagram-3"></i><span>Perbandingan Berpasangan (AHP)</span></a>
            </div>
            <div class="col-12 col-sm-6">
              <a href="input_nilai" class="quick-action info"><i class="bi bi-clipboard-check"></i><span>Penilaian Alternatif</span></a>
            </div>
            <div class="col-12 col-sm-6">
              <a href="hasil" class="quick-action primary"><i class="bi bi-bar-chart-line"></i><span>Hasil & Ranking (TOPSIS)</span></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-6">
        <div class="modern-card">
          <h5 style="font-weight:700;color:#f1f5f9;margin-bottom:16px;font-size:16px;">Ringkasan Proses</h5>
          <ul class="modern-list">
            <li>
              <span class="check-icon <?php echo $totalLokasi > 0 ? 'text-success' : 'text-muted'; ?>">
                <i class="bi <?php echo $totalLokasi > 0 ? 'bi-check-circle-fill' : 'bi-circle'; ?>"></i>
              </span>
              <span>Lokasi terdampak sudah ditambahkan.</span>
            </li>
            <li>
              <span class="check-icon <?php echo $totalLogistik > 0 ? 'text-success' : 'text-muted'; ?>">
                <i class="bi <?php echo $totalLogistik > 0 ? 'bi-check-circle-fill' : 'bi-circle'; ?>"></i>
              </span>
              <span>Kriteria penilaian sudah ditentukan.</span>
            </li>
            <li>
              <span class="check-icon <?php echo $adaPenilaian > 0 ? 'text-success' : 'text-muted'; ?>">
                <i class="bi <?php echo $adaPenilaian > 0 ? 'bi-check-circle-fill' : 'bi-circle'; ?>"></i>
              </span>
              <span>Penilaian lokasi sudah diinput.</span>
            </li>
            <li>
              <span class="check-icon <?php echo $adaPerhitungan > 0 ? 'text-success' : 'text-muted'; ?>">
                <i class="bi <?php echo $adaPerhitungan > 0 ? 'bi-check-circle-fill' : 'bi-circle'; ?>"></i>
              </span>
              <span>Perhitungan prioritas lokasi sudah dijalankan.</span>
            </li>
          </ul>
        </div>
      </div>

      <?php if ($topRanking): ?>
      <div class="col-12">
        <div class="modern-card">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 style="font-weight:700;color:#f1f5f9;margin:0;">Peringkat Prioritas</h5>
            <span style="background:rgba(16,185,129,0.15);color:#6ee7b7;border:1px solid rgba(16,185,129,0.2);padding:4px 14px;border-radius:9999px;font-weight:700;font-size:11px;">LIVE</span>
          </div>
          <div style="height:260px;">
            <canvas id="rankingChart" style="position:relative;width:100%;"></canvas>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>

  </div>
</div>

<?php include '../includes/footer.php'; ?>
<?php if ($topRanking): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('rankingChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($topRanking, 'nama_alternatif')); ?>,
        datasets: [{
            label: 'Nilai Preferensi',
            data: <?php echo json_encode(array_map(function($r){ return (float)$r['nilai_preferensi']; }, $topRanking)); ?>,
            backgroundColor: 'rgba(59, 130, 246, 0.4)',
            borderColor: 'rgba(59,130,246,1)',
            borderWidth: 1,
            borderRadius: 6,
            barPercentage: 0.55,
            categoryPercentage: 0.75,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 2,
        plugins: { legend: { display: false } },
        layout: { padding: 8 },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.03)' }, max: 1, min: 0, ticks: { color: '#94a3b8' } },
            x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
        }
    }
});
</script>
<?php endif; ?>
