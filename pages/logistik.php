<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();
$pageTitle = 'Manajemen Logistik';

$error = '';
$success = '';
$userId = (int)($_SESSION['user_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save' || $action === 'update') {
        $id = $_POST['id'] ?? '';
        $nama = trim($_POST['nama_logistik'] ?? '');
        $satuan = trim($_POST['satuan'] ?? '');
        $stok = (int)($_POST['stok'] ?? 0);

        if ($nama === '' || $satuan === '') {
            $error = 'Nama dan satuan logistik tidak boleh kosong.';
        } elseif (!$id) {
            Database::getInstance()->prepare("INSERT INTO logistik (user_id, nama_logistik, satuan, stok) VALUES (?,?,?,?)")->execute([$userId, $nama, $satuan, $stok]);
            $success = 'Logistik berhasil ditambahkan';
        } else {
            Database::getInstance()->prepare("UPDATE logistik SET nama_logistik=?, satuan=?, stok=? WHERE id_logistik=? AND user_id=?")->execute([$nama, $satuan, $stok, $id, $userId]);
            $success = 'Logistik berhasil diupdate';
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        if ($id !== '') {
            Database::getInstance()->prepare("DELETE FROM logistik WHERE id_logistik=? AND user_id=?")->execute([$id, $userId]);
            $success = 'Logistik berhasil dihapus';
        }
    }
}

$logistikData = Database::getInstance()->prepare("SELECT * FROM logistik WHERE user_id = ? ORDER BY id_logistik")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM logistik WHERE user_id = $userId ORDER BY id_logistik")->fetchAll() : [];
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
  <?php include '../includes/topbar.php'; ?>
  <div class="container-fluid p-3 p-md-4" style="position:relative;z-index:1;">
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h2 class="fw-bold" style="color:#f1f5f9;margin-bottom:4px;">Manajemen Logistik</h2>
        <p style="color:#64748b;margin:0;">Kelola inventaris data bantuan(logistik) untuk distribusi pasca-prioritas lokasi.</p>
      </div>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-warning mb-3"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success mb-3"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="modern-card mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 style="font-weight:700;color:#f1f5f9;margin:0;">Tambah Logistik</h5>
        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#formLogistik">
          <i class="bi bi-chevron-down"></i>
        </button>
      </div>
      <div class="collapse show" id="formLogistik">
        <form method="POST">
          <input type="hidden" name="action" value="save">
          <div class="row g-3">
            <div class="col-12 col-md-5">
              <label class="form-label">Nama Logistik</label>
              <input type="text" name="nama_logistik" class="form-control" required placeholder="Contoh: Beras">
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label">Satuan</label>
              <input type="text" name="satuan" class="form-control" required placeholder="Contoh: Karung">
            </div>
            <div class="col-12 col-md-2">
              <label class="form-label">Stok</label>
              <input type="number" name="stok" class="form-control" value="0" min="0" required>
            </div>
            <div class="col-12 col-md-2 d-flex align-items-end gap-2">
              <button type="submit" class="btn btn-primary">Tambah</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="modern-card">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 style="font-weight:700;color:#f1f5f9;margin:0;">Data Inventaris Logistik</h5>
        <span class="badge bg-light" style="background:rgba(96,165,250,0.15);color:#60a5fa;border:1px solid rgba(96,165,250,0.2);"><?php echo count($logistikData); ?> data</span>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th style="width:80px;">ID</th>
              <th>Nama Logistik</th>
              <th>Satuan</th>
              <th>Stok</th>
              <th style="width:180px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($logistikData as $l): ?>
            <tr>
              <td style="color:#000000;font-weight:600;font-size:13px;">#<?php echo $l['id_logistik']; ?></td>
              <td style="color:#000000;font-weight:500;"><?php echo htmlspecialchars($l['nama_logistik']); ?></td>
              <td style="color:#000000;"><?php echo htmlspecialchars($l['satuan']); ?></td>
              <td>
                <span class="badge" style="background:rgba(16,185,129,0.15);color:#34d399;border:1px solid rgba(16,185,129,0.3);">
                  <?php echo (int)$l['stok']; ?> <?php echo htmlspecialchars($l['satuan']); ?>
                </span>
              </td>
              <td>
                <button type="button"
                        class="btn btn-sm btn-outline-primary btn-edit-logistik"
                        data-bs-toggle="modal"
                        data-bs-target="#editLogistikModal"
                        data-id="<?php echo $l['id_logistik']; ?>"
                        data-nama="<?php echo htmlspecialchars($l['nama_logistik']); ?>"
                        data-satuan="<?php echo htmlspecialchars($l['satuan']); ?>"
                        data-stok="<?php echo (int)$l['stok']; ?>">
                  <i class="bi bi-pencil me-1"></i>Edit
                </button>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin menghapus?')">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?php echo $l['id_logistik']; ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger ms-1"><i class="bi bi-trash me-1"></i>Hapus</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($logistikData)) : ?>
              <tr><td colspan="5" style="text-align:center;color:#000000;padding:32px;">Belum ada data logistik.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Logistik -->
<div class="modal fade" id="editLogistikModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="action" value="update">
        <div class="modal-header">
          <h5 class="modal-title">Edit Logistik</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="editLogistikId">
          <div class="mb-3">
            <label class="form-label">Nama Logistik</label>
            <input type="text" name="nama_logistik" id="editLogistikNama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Satuan</label>
            <input type="text" name="satuan" id="editLogistikSatuan" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" id="editLogistikStok" class="form-control" min="0" required>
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
  var modal = document.getElementById('editLogistikModal');
  if (modal) {
    modal.addEventListener('show.bs.modal', function(event) {
      var button = event.relatedTarget;
      document.getElementById('editLogistikId').value = button.getAttribute('data-id');
      document.getElementById('editLogistikNama').value = button.getAttribute('data-nama');
      document.getElementById('editLogistikSatuan').value = button.getAttribute('data-satuan');
      document.getElementById('editLogistikStok').value = button.getAttribute('data-stok');
    });
  }
});
</script>
