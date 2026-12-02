<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();

$userId = (int)($_SESSION['user_id'] ?? 0);

$defaultKriteria = [
    ['kode' => 'C1', 'nama' => 'Jumlah Korban Terdampak', 'jenis' => 'benefit', 'satuan' => 'Jiwa (1-1000+)'],
    ['kode' => 'C2', 'nama' => 'Tingkat Kerusakan', 'jenis' => 'benefit', 'satuan' => 'Skala 1-5'],
    ['kode' => 'C3', 'nama' => 'Aksesibilitas Wilayah', 'jenis' => 'cost', 'satuan' => 'Skala 1-5'],
    ['kode' => 'C4', 'nama' => 'Tingkat Urgensi', 'jenis' => 'benefit', 'satuan' => 'Skala 1-5'],
    ['kode' => 'C5', 'nama' => 'Ketersediaan Logistik', 'jenis' => 'cost', 'satuan' => 'Skala 1-5'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate'])) {
    Database::getInstance()->prepare("DELETE FROM kriteria WHERE user_id = ?")->execute([$userId]);
    foreach ($defaultKriteria as $k) {
            Database::getInstance()->prepare("INSERT INTO kriteria (user_id, kode_kriteria, nama_kriteria, jenis, satuan) VALUES (?,?,?,?,?)")
                ->execute([$userId, $k['kode'], $k['nama'], $k['jenis'], $k['satuan']]);
    }
    $success = '5 kriteria penelitian berhasil ditambahkan. Data lama telah diganti.';
}

$existingCount = (int)Database::getInstance()->prepare("SELECT COUNT(*) FROM kriteria WHERE user_id = ?")->execute([$userId]) ? Database::getInstance()->query("SELECT COUNT(*) FROM kriteria WHERE user_id = $userId")->fetchColumn() : 0;
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
  <?php include '../includes/topbar.php'; ?>
  <div class="p-3 p-md-4">
    <div class="row g-3 g-md-4">
      <div class="col-12 col-lg-8">
        <h2 class="fw-bold mb-1 text-dark">Setup Kriteria Penelitian</h2>
        <p class="text-muted mb-3">Generate 5 kriteria wajib penelitian sesuai metode AHP-TOPSIS.</p>

        <?php if (!empty($success)): ?>
          <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="modern-card mb-3">
          <h5 class="mb-3">5 Kriteria Wajib Penelitian</h5>
          <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
              <thead class="table-dark">
                <tr>
                  <th>Kode</th>
                  <th>Nama Kriteria</th>
                  <th>Jenis</th>
                  <th>Satuan</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($defaultKriteria as $k): ?>
                  <tr>
                    <td class="fw-semibold"><?php echo $k['kode']; ?></td>
                    <td><?php echo $k['nama']; ?></td>
                    <td>
                      <span class="badge" style="background:<?php echo $k['jenis']==='benefit' ? 'rgba(16,185,129,0.15)' : 'rgba(245,158,11,0.15)'; ?>;color:<?php echo $k['jenis']==='benefit' ? '#34d399' : '#fcd34d'; ?>;border:1px solid <?php echo $k['jenis']==='benefit' ? 'rgba(16,185,129,0.3)' : 'rgba(245,158,11,0.3)'; ?>;">
                        <?php echo ucfirst($k['jenis']); ?>
                      </span>
                    </td>
                    <td><?php echo $k['satuan']; ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <form method="POST" onsubmit="return confirm('Ini akan menghapus semua kriteria lama dan mengganti dengan 5 kriteria penelitian. Lanjutkan?');">
          <button type="submit" name="generate" class="btn btn-primary"><i class="bi bi-download me-1"></i> Generate Kriteria</button>
          <a href="kriteria" class="btn btn-outline-secondary ms-2">Kelola Kriteria</a>
        </form>
        <p class="text-muted mt-2" style="font-size:12px;">Data yang sudah ada tidak akan ditimpa.</p>
      </div>
      <div class="col-12 col-lg-4">
        <div class="modern-card">
          <h6 class="fw-bold mb-2">Informasi</h6>
          <ul class="mb-0 text-muted">
            <li>Halaman ini untuk mereset dan generate 5 kriteria penelitian sesuai proposal.</li>
            <li>Semua kriteria lama akan diganti dengan 5 kriteria baru.</li>
            <li>Jumlah kriteria yang saat ini: <strong><?php echo $existingCount; ?></strong></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
