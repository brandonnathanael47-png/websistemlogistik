<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();
$pageTitle = 'Input Penilaian Lokasi';

$error = '';
$success = '';
$userId = (int)($_SESSION['user_id'] ?? 0);

$kriteriaData = Database::getInstance()->prepare("SELECT * FROM kriteria WHERE user_id = ? ORDER BY id_kriteria")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM kriteria WHERE user_id = $userId ORDER BY id_kriteria")->fetchAll() : [];
$alternatifData = Database::getInstance()->prepare("SELECT * FROM alternatif WHERE user_id = ? ORDER BY id_alternatif")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM alternatif WHERE user_id = $userId ORDER BY id_alternatif")->fetchAll() : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_location' || $action === 'update_location') {
        $id = $_POST['id'] ?? '';
        $nama = trim($_POST['nama_alternatif'] ?? '');

        if ($nama === '') {
            $error = 'Nama lokasi tidak boleh kosong.';
        } elseif (!$id) {
            Database::getInstance()->prepare("INSERT INTO alternatif (user_id, nama_alternatif) VALUES (?,?)")->execute([$userId, $nama]);
            $success = 'Lokasi berhasil ditambahkan';
        } else {
            Database::getInstance()->prepare("UPDATE alternatif SET nama_alternatif=? WHERE id_alternatif=? AND user_id=?")->execute([$nama, $id, $userId]);
            $success = 'Lokasi berhasil diupdate';
        }
    } elseif ($action === 'delete_location') {
        $id = $_POST['id'] ?? '';
        if ($id !== '') {
            Database::getInstance()->prepare("DELETE FROM alternatif WHERE id_alternatif=? AND user_id=?")->execute([$id, $userId]);
            $success = 'Lokasi berhasil dihapus';
        }
    } elseif ($action === 'save_nilai') {
        Database::getInstance()->prepare("DELETE FROM nilai_alternatif WHERE user_id = ?")->execute([$userId]);

        $nilai = $_POST['nilai'] ?? [];
        foreach ($nilai as $idAlternatif => $values) {
            foreach ($values as $idKriteria => $value) {
                if ($value !== '') {
                    Database::getInstance()->prepare("INSERT INTO nilai_alternatif (user_id, id_alternatif, id_kriteria, nilai) VALUES (?,?,?,?)")
                        ->execute([$userId, $idAlternatif, $idKriteria, $value]);
                }
            }
        }
        $success = 'Penilaian berhasil disimpan';
    }
}

$editAlternatif = null;
if (isset($_GET['edit'])) {
    $editAlternatif = Database::getInstance()->prepare("SELECT * FROM alternatif WHERE id_alternatif=? AND user_id=?")->execute([$_GET['edit'], $userId]) ? Database::getInstance()->query("SELECT * FROM alternatif WHERE id_alternatif={$_GET['edit']} AND user_id=$userId")->fetch() : null;
}

if (count($kriteriaData) < 1 || count($alternatifData) < 1) {
    $error = 'Tambahkan minimal 1 kriteria dan 1 lokasi terlebih dahulu';
}

$existingValues = [];
foreach (Database::getInstance()->prepare("SELECT * FROM nilai_alternatif WHERE user_id = ?")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM nilai_alternatif WHERE user_id = $userId")->fetchAll() : [] as $row) {
    $existingValues[$row['id_alternatif']][$row['id_kriteria']] = $row['nilai'];
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
  <?php include '../includes/topbar.php'; ?>
  <div class="p-3 p-md-4">
    <div class="modern-dashboard">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 class="fw-bold mb-1 text-dark">Input Penilaian Lokasi</h2>
          <p class="text-muted mb-0">Berikan nilai penilaian setiap lokasi berdasarkan 5 kriteria.</p>
        </div>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-warning"><?php echo $error; ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php endif; ?>

      <div class="modern-card mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h5 class="mb-0">Tambah Lokasi</h5>
          <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#formLokasi">
            <i class="bi bi-chevron-down"></i>
          </button>
        </div>
        <div class="collapse show" id="formLokasi">
          <form method="POST">
            <input type="hidden" name="action" value="save_location">
            <div class="row g-3">
              <div class="col-12 col-md-8">
                <label class="form-label">Nama Lokasi</label>
                <input type="text" name="nama_alternatif" class="form-control" required placeholder="Contoh: Kelurahan A">
              </div>
              <div class="col-12 col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">Tambah</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="modern-card mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h5 class="mb-0">Data Lokasi</h5>
          <span class="badge" style="background:rgba(96,165,250,0.15);color:#60a5fa;border:1px solid rgba(96,165,250,0.2);"><?php echo count($alternatifData); ?> data</span>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th style="width:80px;">ID</th>
                <th>Nama Lokasi</th>
                <th style="width:180px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($alternatifData as $a): ?>
              <tr>
                <td style="color:#000000">#<?php echo $a['id_alternatif']; ?></td>
                <td style="color:#000000;font-weight:500;"><?php echo htmlspecialchars($a['nama_alternatif']); ?></td>
                <td>
                  <button type="button"
                          class="btn btn-sm btn-outline-primary btn-edit-lokasi"
                          data-bs-toggle="modal"
                          data-bs-target="#editLokasiModal"
                          data-id="<?php echo $a['id_alternatif']; ?>"
                          data-nama="<?php echo htmlspecialchars($a['nama_alternatif']); ?>">
                    <i class="bi bi-pencil me-1"></i>Edit
                  </button>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin menghapus?')">
                    <input type="hidden" name="action" value="delete_location">
                    <input type="hidden" name="id" value="<?php echo $a['id_alternatif']; ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger ms-1"><i class="bi bi-trash me-1"></i>Hapus</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($alternatifData)) : ?>
                <tr><td colspan="3" style="text-align:center;color:#000000">Belum ada data lokasi.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php if (count($kriteriaData) >= 1 && count($alternatifData) >= 1): ?>
      <div class="modern-card">
        <h5 class="mb-3">Matriks Penilaian</h5>
        <form method="POST">
          <input type="hidden" name="action" value="save_nilai">
          <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
              <thead class="table-dark">
                <tr>
                  <th>Lokasi</th>
                  <?php foreach ($kriteriaData as $k): ?>
                    <th class="text-center"><?php echo htmlspecialchars($k['kode_kriteria']); ?></th>
                  <?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($alternatifData as $a): ?>
                  <tr>
                    <td class="fw-semibold"><?php echo htmlspecialchars($a['nama_alternatif']); ?></td>
                    <?php foreach ($kriteriaData as $k): ?>
                      <td>
                        <input type="number" min="0" step="any"
                               name="nilai[<?php echo $a['id_alternatif']; ?>][<?php echo $k['id_kriteria']; ?>]"
                               class="form-control form-control-sm"
                               value="<?php echo $existingValues[$a['id_alternatif']][$k['id_kriteria']] ?? ''; ?>"
                               required>
                      </td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="d-flex justify-content-end mt-3">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Penilaian</button>
          </div>
        </form>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Modal Edit Lokasi -->
<div class="modal fade" id="editLokasiModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="action" value="update_location">
        <div class="modal-header">
          <h5 class="modal-title">Edit Lokasi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="editLokasiId">
          <div class="mb-3">
            <label class="form-label">Nama Lokasi</label>
            <input type="text" name="nama_alternatif" id="editLokasiNama" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var modal = document.getElementById('editLokasiModal');
  if (modal) {
    modal.addEventListener('show.bs.modal', function(event) {
      var button = event.relatedTarget;
      document.getElementById('editLokasiId').value = button.getAttribute('data-id');
      document.getElementById('editLokasiNama').value = button.getAttribute('data-nama');
    });
  }
});
</script>
