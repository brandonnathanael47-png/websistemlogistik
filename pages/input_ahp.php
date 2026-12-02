<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../classes/ahp_calculator.php';
requireLogin();
$pageTitle = 'Perbandingan Berpasangan (AHP)';

$error = '';
$success = '';
$adaBobotHalaman = 0;
$userId = (int)($_SESSION['user_id'] ?? 0);

$kriteriaData = Database::getInstance()->prepare("SELECT * FROM kriteria WHERE user_id = ? ORDER BY id_kriteria")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM kriteria WHERE user_id = $userId ORDER BY id_kriteria")->fetchAll() : [];

if (count($kriteriaData) < 2) {
    $error = 'Minimal 2 kriteria diperlukan untuk perbandingan berpasangan';
}

$existingMatrix = Database::getInstance()->prepare("SELECT * FROM ahp_kriteria WHERE user_id = ?")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM ahp_kriteria WHERE user_id = $userId")->fetchAll() : [];
$adaBobotHalaman = (int)Database::getInstance()->prepare("SELECT COUNT(*) FROM bobot_kriteria WHERE user_id = ?")->execute([$userId]) ? Database::getInstance()->query("SELECT COUNT(*) FROM bobot_kriteria WHERE user_id = $userId")->fetchColumn() : 0;

$matrixValues = [];
foreach ($existingMatrix as $row) {
    $id1 = array_search($row['id_kriteria_1'], array_column($kriteriaData, 'id_kriteria'));
    $id2 = array_search($row['id_kriteria_2'], array_column($kriteriaData, 'id_kriteria'));
    if ($id1 !== false && $id2 !== false) {
        $matrixValues[$id1][$id2] = $row['nilai_perbandingan'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['matrix'])) {
    $matrix = $_POST['matrix'];
    $n = count($kriteriaData);

    Database::getInstance()->prepare("DELETE FROM ahp_kriteria WHERE user_id = ?")->execute([$userId]);
    Database::getInstance()->prepare("DELETE FROM bobot_kriteria WHERE user_id = ?")->execute([$userId]);

    foreach ($matrix as $i => $row) {
        foreach ($row as $j => $value) {
            if ($value !== '' && $i !== $j) {
                Database::getInstance()->prepare("INSERT INTO ahp_kriteria (user_id, id_kriteria_1, id_kriteria_2, nilai_perbandingan) VALUES (?,?,?,?)")
                    ->execute([$userId, $kriteriaData[$i]['id_kriteria'], $kriteriaData[$j]['id_kriteria'], str_replace(',', '.', $value)]);
            }
        }
    }

    $ahp = new AHPCalculator();

    $fullMatrix = [];
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {
            if ($i == $j) {
                $fullMatrix[$i][$j] = 1;
            } elseif (isset($matrix[$i][$j]) && $matrix[$i][$j] !== '') {
                $fullMatrix[$i][$j] = (float)str_replace(',', '.', $matrix[$i][$j]);
            } elseif (isset($matrix[$j][$i]) && $matrix[$j][$i] !== '') {
                $fullMatrix[$i][$j] = 1 / (float)str_replace(',', '.', $matrix[$j][$i]);
            } else {
                $fullMatrix[$i][$j] = 1;
            }
        }
    }

    $ahp->setCriteria(array_column($kriteriaData, 'id_kriteria'));
    $ahp->setComparisonMatrix($fullMatrix);
    $result = $ahp->calculate();

    if ($ahp->isConsistent()) {
            foreach ($result['weights'] as $i => $weight) {
                Database::getInstance()->prepare("INSERT INTO bobot_kriteria (user_id, id_kriteria, nilai_bobot, consistency_ratio) VALUES (?,?,?,?)")
                    ->execute([$userId, $kriteriaData[$i]['id_kriteria'], $weight, $result['cr']]);
            }
        $success = 'Prioritas distribusi berhasil disimpan. CR = ' . number_format($result['cr'], 4) . ' (Konsisten)';
    } else {
        $error = 'CR = ' . number_format($result['cr'], 4) . ' (Tidak Konsisten, CR >= 0.1). Silakan periksa kembali.';
        Database::getInstance()->prepare("DELETE FROM ahp_kriteria WHERE user_id = ?")->execute([$userId]);
}
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">
  <?php include '../includes/topbar.php'; ?>
  <div class="p-3 p-md-4">
    <div class="row g-3 g-md-4">
      <div class="col-12 col-lg-8">
        <h2 class="fw-bold mb-1 text-dark">Perbandingan Berpasangan (AHP)</h2>
        <p class="text-muted mb-3">Tentukan bobot prioritas kriteria menggunakan matriks perbandingan berpasangan.</p>

        <?php if ($error): ?>
          <div class="alert alert-warning"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="modern-card">
          <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge bg-light text-dark border">1 = Sama penting</span>
            <span class="badge bg-light text-dark border">3 = Sedikit lebih penting</span>
            <span class="badge bg-light text-dark border">5 = Lebih penting</span>
            <span class="badge bg-light text-dark border">7 = Sangat lebih penting</span>
            <span class="badge bg-light text-dark border">9 = Paling penting</span>
          </div>

            <form method="POST">
            <div class="table-responsive">
              <table class="table table-bordered align-middle mb-0" id="matrixTable">
                <thead class="table-dark">
                  <tr>
                    <th></th>
                    <?php foreach ($kriteriaData as $k): ?>
                      <th class="text-center"><?php echo htmlspecialchars($k['kode_kriteria']); ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($kriteriaData as $i => $k1): ?>
                    <tr>
                      <td class="fw-semibold"><?php echo htmlspecialchars($k1['kode_kriteria']); ?></td>
                      <?php foreach ($kriteriaData as $j => $k2): ?>
                        <?php if ($i == $j): ?>
                          <td class="text-center bg-light"><strong>1</strong></td>
                         <?php else: ?>
                           <td>
                             <input type="text" inputmode="decimal"
                                    name="matrix[<?php echo $i; ?>][<?php echo $j; ?>]"
                                    class="form-control form-control-sm ahp-input"
                                    value="<?php echo $matrixValues[$i][$j] ?? ''; ?>"
                                    data-row="<?php echo $i; ?>" data-col="<?php echo $j; ?>">
                           </td>
                         <?php endif; ?>
                      <?php endforeach; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="d-flex justify-content-end mt-3">
              <button type="submit" class="btn btn-primary"><i class="bi bi-calculator me-1"></i> Simpan & Hitung Prioritas</button>
            </div>
          </form>
        </div>
      </div>
      <div class="col-12 col-lg-4">
        <div class="modern-card mb-3">
          <h6 class="fw-bold mb-2">Informasi</h6>
          <ul class="mb-0 text-muted">
            <li>Masukkan satu sisi matriks, sisi sebaliknya otomatis terisi 1/nilai.</li>
            <li>Pastikan konsisten agar hasil prioritas valid.</li>
            <li>Hasil CR akan ditampilkan setelah perhitungan.</li>
          </ul>
        </div>
        <div class="modern-card">
          <h6 class="fw-bold mb-2">Data Terkini</h6>
          <div class="d-flex justify-content-between mb-1"><span>Total Kriteria</span><strong><?php echo count($kriteriaData); ?></strong></div>
          <div class="d-flex justify-content-between"><span>Total Bobot Tersimpan</span><strong><?php echo $adaBobotHalaman; ?></strong></div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function normalizeNumber(value){
  if(value === null || value === undefined) return '';
  return String(value).replace(',', '.').trim();
}
function toNumber(value){
  var n = parseFloat(normalizeNumber(value));
  return isNaN(n) ? null : n;
}
function isValidAhp(value){
  var n = toNumber(value);
  return n !== null && n >= 1/9 && n <= 9;
}
function round3(value){
  return Math.round(value * 1000) / 1000;
}

document.querySelectorAll('.ahp-input').forEach(function(input){
  input.addEventListener('input', function(){
    this.value = normalizeNumber(this.value);
  });
  input.addEventListener('blur', function(){
    var n = toNumber(this.value);
    if(n === null){
      this.value = '';
      return;
    }
    if(n < 1/9 || n > 9){
      this.value = round3(n);
      alert('Nilai harus antara 0,111 dan 9');
    } else {
      this.value = round3(n);
      if(n && n > 0){
        var row = this.dataset.row;
        var col = this.dataset.col;
        var reciprocal = 1 / n;
        var targetInput = document.querySelector('input[data-row="'+col+'"][data-col="'+row+'"]');
        if(targetInput && targetInput.value.trim() === ''){
          targetInput.value = round3(reciprocal);
        }
      }
    }
  });
});

var form = document.querySelector('#matrixTable').closest('form');
if(form){
  form.addEventListener('submit', function(e){
    var invalidInput = null;
    document.querySelectorAll('.ahp-input').forEach(function(input){
      var val = input.value.trim();
      if(val !== '' && !isValidAhp(val)){
        invalidInput = invalidInput || input;
      }
    });
    if(invalidInput){
      e.preventDefault();
      alert('Mohon isi nilai matriks dengan benar.\nRentang nilai: 0,111 sampai 9.');
      invalidInput.focus();
    }
  });
}
</script>
<?php include '../includes/footer.php'; ?>