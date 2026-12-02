<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../classes/ahp_calculator.php';
require_once '../classes/topsis_calculator.php';
requireLogin();
$pageTitle = 'Hasil Prioritas TOPSIS';

$userId = (int)($_SESSION['user_id'] ?? 0);

$kriteriaData = Database::getInstance()->prepare("SELECT * FROM kriteria WHERE user_id = ? ORDER BY id_kriteria")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM kriteria WHERE user_id = $userId ORDER BY id_kriteria")->fetchAll() : [];
$alternatifData = Database::getInstance()->prepare("SELECT * FROM alternatif WHERE user_id = ? ORDER BY id_alternatif")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM alternatif WHERE user_id = $userId ORDER BY id_alternatif")->fetchAll() : [];
$bobotData = Database::getInstance()->prepare("SELECT * FROM bobot_kriteria WHERE user_id = ? ORDER BY id_kriteria")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM bobot_kriteria WHERE user_id = $userId ORDER BY id_kriteria")->fetchAll() : [];

$ahpResult = null;
$topsisResult = null;
$ahpConsistent = true;

if (count($kriteriaData) >= 2 && count($bobotData) >= count($kriteriaData)) {
    $ahpMatrixRaw = Database::getInstance()->prepare("SELECT * FROM ahp_kriteria WHERE user_id = ?")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM ahp_kriteria WHERE user_id = $userId")->fetchAll() : [];
    $ahp = new AHPCalculator();
    $n = count($kriteriaData);

    $fullMatrix = [];
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {
            if ($i == $j) {
                $fullMatrix[$i][$j] = 1;
            } else {
                $fullMatrix[$i][$j] = 1;
                foreach ($ahpMatrixRaw as $row) {
                    $p1 = array_search($row['id_kriteria_1'], array_column($kriteriaData, 'id_kriteria'));
                    $p2 = array_search($row['id_kriteria_2'], array_column($kriteriaData, 'id_kriteria'));
                    if ($p1 !== false && $p2 !== false && $p1 == $i && $p2 == $j) {
                        $fullMatrix[$i][$j] = $row['nilai_perbandingan'];
                        break;
                    }
                }
            }
        }
    }

    $ahp->setCriteria(array_column($kriteriaData, 'id_kriteria'));
    $ahp->setComparisonMatrix($fullMatrix);
    $ahpResult = $ahp->calculate();
    $ahpConsistent = $ahp->isConsistent();

    foreach ($ahpResult['weights'] as $i => $weight) {
        Database::getInstance()->prepare("UPDATE bobot_kriteria SET nilai_bobot = ?, consistency_ratio = ? WHERE id_kriteria = ?")
            ->execute([$weight, $ahp->getCR(), $kriteriaData[$i]['id_kriteria']]);
    }
}

if (count($alternatifData) >= 1 && count($bobotData) >= 1) {
    $nilaiRaw = Database::getInstance()->prepare("SELECT * FROM nilai_alternatif WHERE user_id = ?")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM nilai_alternatif WHERE user_id = $userId")->fetchAll() : [];

    $alternatifById = [];
    foreach ($alternatifData as $idx => $a) {
        $alternatifById[$a['id_alternatif']] = $idx;
    }

    $decisionMatrix = array_fill(0, count($alternatifData), array_fill(0, count($kriteriaData), 0));

    foreach ($nilaiRaw as $row) {
        $altIdx = $alternatifById[$row['id_alternatif']] ?? null;
        $kriteriaIdx = array_search($row['id_kriteria'], array_column($kriteriaData, 'id_kriteria'));
        if ($altIdx !== null && $kriteriaIdx !== false) {
            $decisionMatrix[$altIdx][$kriteriaIdx] = $row['nilai'];
        }
    }

    $weights = [];
    $types = [];
    foreach ($kriteriaData as $idx => $k) {
        foreach ($bobotData as $b) {
            if ((int)$b['id_kriteria'] === (int)$k['id_kriteria']) {
                $weights[$idx] = $b['nilai_bobot'];
                $types[$idx] = $k['jenis'];
                break;
            }
        }
    }

    $topsis = new TOPSISCalculator();
    $topsis->setCriteriaWeights($weights);
    $topsis->setCriteriaTypes($types);
    $topsis->setDecisionMatrix($decisionMatrix);
    $topsisResult = $topsis->calculate();

    if ($topsisResult && !isset($topsisResult['error'])) {
        $ranking = 1;
        Database::getInstance()->prepare("DELETE FROM hasil_ranking WHERE user_id = ?")->execute([$userId]);

        foreach ($topsisResult['preference_scores'] as $altIdx => $score) {
            $idAlt = $alternatifData[$altIdx]['id_alternatif'];
            Database::getInstance()->prepare("INSERT INTO hasil_ranking (user_id, id_alternatif, nilai_preferensi, ranking) VALUES (?,?,?,?)")
                ->execute([$userId, $idAlt, $score, $ranking]);
            $ranking++;
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">
  <?php include '../includes/topbar.php'; ?>
  <div class="p-3 p-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-1 pb-2 mb-3">
      <div>
        <h2 class="fw-bold mb-1 text-dark">Hasil Prioritas TOPSIS</h2>
        <p class="text-muted mb-0">Menampilkan langkah perhitungan dan ranking prioritas distribusi.</p>
      </div>
      <button class="btn btn-outline-primary no-print" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak PDF</button>
    </div>

    <div class="modern-card mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="mb-0">Perhitungan Bobot (AHP)</h5>
      </div>
      <?php if ($ahpResult): ?>
        <div class="mb-3">
          <h6 class="text-muted text-uppercase ls-1" style="font-size: 12px;"><strong>Matriks Perbandingan</strong></h6>
          <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
              <tbody>
                <?php foreach ($ahpResult['matrix'] as $i => $row): ?>
                  <tr>
                    <td class="fw-semibold"><?php echo $kriteriaData[$i]['kode_kriteria']; ?></td>
                    <?php foreach ($row as $val): ?>
                      <td class="text-center"><?php echo number_format($val, 2); ?></td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

          <div class="mb-3">
            <h6 class="text-muted text-uppercase ls-1" style="font-size: 12px;"><strong>Bobot Prioritas</strong></h6>
            <div class="table-responsive">
              <table class="table table-bordered table-sm mb-0">
                <thead><tr><th>Kriteria</th><th>Bobot</th></tr></thead>
              <tbody>
                <?php foreach ($ahpResult['weights'] as $i => $weight): ?>
                  <tr>
                    <td><?php echo $kriteriaData[$i]['nama_kriteria']; ?></td>
                    <td><?php echo number_format($weight, 6); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div>
          <h6 class="text-muted text-uppercase ls-1" style="font-size: 12px;"><strong>Consistency Ratio (CR)</strong></h6>
          <p>CI = <?php echo number_format($ahpResult['ci'], 6); ?></p>
          <p>CR = <?php echo number_format($ahpResult['cr'], 6); ?></p>
          <?php if ($ahpResult['cr'] >= 0.1): ?>
            <div class="alert alert-warning">CR >= 0.1, data tidak konsisten. Silakan cek kembali.</div>
          <?php else: ?>
            <div class="alert alert-success">CR < 0.1, data konsisten.</div>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div class="alert alert-info">Belum ada data prioritas. Silakan input di halaman <a href="input_ahp">Perbandingan Berpasangan (AHP)</a>.</div>
      <?php endif; ?>
    </div>

    <div class="modern-card mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="mb-0">Perhitungan TOPSIS</h5>
      </div>
      <?php if ($topsisResult && !isset($topsisResult['error'])): ?>
        <div class="mb-3">
          <h6 class="text-muted text-uppercase ls-1" style="font-size: 12px;"><strong>Matriks Normalisasi</strong></h6>
          <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
              <thead><tr><th>Lokasi</th><?php foreach ($kriteriaData as $k) echo '<th>'.$k['kode_kriteria'].'</th>'; ?></tr></thead>
              <tbody>
                <?php foreach ($topsisResult['normalized_matrix'] as $i => $row): ?>
                  <tr>
                    <td class="fw-semibold"><?php echo $alternatifData[$i]['nama_alternatif']; ?></td>
                    <?php foreach ($row as $val): ?>
                      <td class="text-center"><?php echo number_format($val, 4); ?></td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="mb-3">
          <h6 class="text-muted text-uppercase ls-1" style="font-size: 12px;"><strong>Matriks Terbobot</strong></h6>
          <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
              <thead><tr><th>Lokasi</th><?php foreach ($kriteriaData as $k) echo '<th>'.$k['kode_kriteria'].'</th>'; ?></tr></thead>
              <tbody>
                <?php foreach ($topsisResult['weighted_matrix'] as $i => $row): ?>
                  <tr>
                    <td class="fw-semibold"><?php echo $alternatifData[$i]['nama_alternatif']; ?></td>
                    <?php foreach ($row as $val): ?>
                      <td class="text-center"><?php echo number_format($val, 4); ?></td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <h6 class="text-muted text-uppercase ls-1" style="font-size: 12px;"><strong>Solusi Ideal Positif (A+)</strong></h6>
            <ul class="mb-0">
              <?php foreach ($topsisResult['ideal_positive'] as $j => $val): ?>
                <li><?php echo $kriteriaData[$j]['kode_kriteria']; ?>: <?php echo number_format($val, 4); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="col-md-6">
            <h6 class="text-muted text-uppercase ls-1" style="font-size: 12px;"><strong>Solusi Ideal Negatif (A-)</strong></h6>
            <ul class="mb-0">
              <?php foreach ($topsisResult['ideal_negative'] as $j => $val): ?>
                <li><?php echo $kriteriaData[$j]['kode_kriteria']; ?>: <?php echo number_format($val, 4); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>

        <div class="mb-3">
          <h6 class="text-muted text-uppercase ls-1" style="font-size: 12px;"><strong>Jarak ke Solusi Ideal</strong></h6>
          <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
              <thead><tr><th>Lokasi</th><th>D+</th><th>D-</th></tr></thead>
              <tbody>
                <?php foreach ($topsisResult['distances_positive'] as $i => $dPos): ?>
                  <tr>
                    <td><?php echo $alternatifData[$i]['nama_alternatif']; ?></td>
                    <td><?php echo number_format($dPos, 6); ?></td>
                    <td><?php echo number_format($topsisResult['distances_negative'][$i], 6); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div>
          <h6 class="text-muted text-uppercase ls-1" style="font-size: 12px;"><strong>Nilai Preferensi (V) & Ranking</strong></h6>
          <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
              <thead><tr><th>Ranking</th><th>Lokasi</th><th>Nilai Preferensi</th></tr></thead>
              <tbody>
                <?php $rank = 1; foreach ($topsisResult['preference_scores'] as $i => $score): ?>
                  <tr>
                    <td><?php echo $rank++; ?></td>
                    <td><?php echo $alternatifData[$i]['nama_alternatif']; ?></td>
                    <td><?php echo number_format($score, 6); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php else: ?>
        <div class="alert alert-info">Belum ada data penilaian. Silakan input di halaman <a href="input_nilai">Input Penilaian</a>.</div>
      <?php endif; ?>
    </div>

    <?php if ($topsisResult && !isset($topsisResult['error'])): ?>
    <div class="modern-card">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="mb-0">Grafik Ranking</h5>
      </div>
      <div style="height: 280px;">
        <canvas id="rankingChart" style="position: relative; width: 100%;"></canvas>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<?php if ($topsisResult && !isset($topsisResult['error']) && !empty($alternatifData)): ?>
<script>
const ctx = document.getElementById('rankingChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($alternatifData, 'nama_alternatif')); ?>,
        datasets: [{
            label: 'Nilai Preferensi',
            data: <?php echo json_encode(array_values($topsisResult['preference_scores'])); ?>,
            backgroundColor: 'rgba(59,130,246,0.35)',
            borderColor: 'rgba(59,130,246,1)',
            borderWidth: 1,
            borderRadius: 8,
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
            y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.03)' }, max: 1, min: 0 },
            x: { grid: { display: false } }
        }
    }
});
</script>
<?php endif; ?>