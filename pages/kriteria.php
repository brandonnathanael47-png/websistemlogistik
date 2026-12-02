<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();
$pageTitle = 'Data Kriteria';

$error = '';
$success = '';
$userId = (int)($_SESSION['user_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save' || $action === 'update') {
        $id = $_POST['id'] ?? '';
        $kode = trim($_POST['kode_kriteria'] ?? '');
        $nama = trim($_POST['nama_kriteria'] ?? '');
        $jenis = $_POST['jenis'] ?? 'benefit';
        $satuan = trim($_POST['satuan'] ?? '');

        if ($kode === '' || $nama === '' || $satuan === '' || !in_array($jenis, ['benefit','cost'], true)) {
            $error = 'Data form tidak valid.';
        } elseif (!$id) {
            Database::getInstance()->prepare("INSERT INTO kriteria (user_id, kode_kriteria, nama_kriteria, jenis, satuan) VALUES (?,?,?,?,?)")->execute([$userId, $kode, $nama, $jenis, $satuan]);
            $success = 'Kriteria berhasil ditambahkan';
        } else {
            Database::getInstance()->prepare("UPDATE kriteria SET kode_kriteria=?, nama_kriteria=?, jenis=?, satuan=? WHERE id_kriteria=? AND user_id=?")->execute([$kode, $nama, $jenis, $satuan, $id, $userId]);
            $success = 'Kriteria berhasil diupdate';
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        if ($id !== '') {
            Database::getInstance()->prepare("DELETE FROM kriteria WHERE id_kriteria=? AND user_id=?")->execute([$id, $userId]);
            $success = 'Kriteria berhasil dihapus';
        }
    }
}

$kriteriaData = Database::getInstance()->prepare("SELECT * FROM kriteria WHERE user_id = ? ORDER BY id_kriteria")->execute([$userId]) ? Database::getInstance()->query("SELECT * FROM kriteria WHERE user_id = $userId ORDER BY id_kriteria")->fetchAll() : [];
$editData = null;
if (isset($_GET['edit'])) {
    $editData = Database::getInstance()->prepare("SELECT * FROM kriteria WHERE id_kriteria=? AND user_id=?")->execute([$_GET['edit'], $userId]) ? Database::getInstance()->query("SELECT * FROM kriteria WHERE id_kriteria={$_GET['edit']} AND user_id=$userId")->fetch() : null;
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
  <?php include '../includes/topbar.php'; ?>
  <div class="container-fluid p-3 p-md-4" style="position:relative;z-index:1;">
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h2 class="fw-bold" style="color:#f1f5f9;margin-bottom:4px;">Data Kriteria</h2>
        <p style="color:#64748b;margin:0;">Kelola 5 kriteria penilaian untuk prioritas lokasi bencana.</p>
      </div>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-warning mb-3"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success mb-3"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Form Tambah -->
    <div class="modern-card mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
         <h5 style="font-weight:700;color:#f1f5f9;margin:0;">Tambah Kriteria</h5>
         <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#formKriteria">
           <i class="bi bi-chevron-down"></i>
         </button>
      </div>
       <div class="collapse show" id="formKriteria">
         <form method="POST">
           <input type="hidden" name="action" value="save">
           <div class="row g-3">
             <div class="col-12 col-md-4">
               <label class="form-label">Kode Kriteria</label>
               <input type="text" name="kode_kriteria" class="form-control" required placeholder="Contoh: C1">
             </div>
              <div class="col-12 col-md-5">
                <label class="form-label">Nama Kriteria</label>
                <input type="text" name="nama_kriteria" class="form-control" required placeholder="Contoh: Jumlah Korban">
              </div>
              <div class="col-12 col-md-2">
                <label class="form-label">Jenis Kriteria</label>
                <select name="jenis" class="form-select" required>
                  <option value="benefit">Benefit</option>
                  <option value="cost">Cost</option>
                </select>
              </div>
              <div class="col-12 col-md-3">
                <label class="form-label">Satuan</label>
                <input type="text" name="satuan" class="form-control" required placeholder="Contoh: Jiwa / Skala 1-5">
              </div>
            <div class="col-12 d-flex gap-2">
              <button type="submit" class="btn btn-primary">Tambah</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Table -->
    <div class="modern-card">
      <div class="d-flex align-items-center justify-content-between mb-3">
       <h5 style="font-weight:700;color:#f1f5f9;margin:0;">Data Kriteria</h5>
       <span class="badge bg-light" style="background:rgba(96,165,250,0.15);color:#60a5fa;border:1px solid rgba(96,165,250,0.2);"><?php echo count($kriteriaData); ?> data</span>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th style="width:80px;">ID</th>
              <th>Kode Kriteria</th>
              <th>Nama Kriteria</th>
              <th>Jenis</th>
              <th>Satuan</th>
              <th style="width:180px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($kriteriaData as $k): ?>
            <tr>
              <td style="color:#000000;font-weight:600;font-size:13px;">#<?php echo $k['id_kriteria']; ?></td>
              <td style="color:#000000;font-weight:500;"><?php echo htmlspecialchars($k['kode_kriteria']); ?></td>
              <td style="color:#000000;"><?php echo htmlspecialchars($k['nama_kriteria']); ?></td>
              <td>
                <span class="badge" style="background:<?php echo $k['jenis']==='benefit' ? 'rgba(16,185,129,0.15)' : 'rgba(245,158,11,0.15)'; ?>;color:<?php echo $k['jenis']==='benefit' ? '#34d399' : '#fcd34d'; ?>;border:1px solid <?php echo $k['jenis']==='benefit' ? 'rgba(16,185,129,0.3)' : 'rgba(245,158,11,0.3)'; ?>;">
                  <?php echo ucfirst($k['jenis']); ?>
                </span>
              </td>
              <td style="color:#000000;"><?php echo htmlspecialchars($k['satuan']); ?></td>
              <td>
                <button type="button"
                        class="btn btn-sm btn-outline-primary btn-edit"
                        data-bs-toggle="modal"
                        data-bs-target="#editModal"
                        data-id="<?php echo $k['id_kriteria']; ?>"
                        data-kode="<?php echo htmlspecialchars($k['kode_kriteria']); ?>"
                        data-nama="<?php echo htmlspecialchars($k['nama_kriteria']); ?>"
                        data-jenis="<?php echo $k['jenis']; ?>"
                        data-satuan="<?php echo htmlspecialchars($k['satuan']); ?>">
                  <i class="bi bi-pencil me-1"></i>Edit
                </button>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin menghapus?')">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?php echo $k['id_kriteria']; ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger ms-1"><i class="bi bi-trash me-1"></i>Hapus</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($kriteriaData)) : ?>
              <tr><td colspan="6" style="text-align:center;color:#000000;padding:32px;">Belum ada data kriteria.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST">
          <input type="hidden" name="action" value="update">
          <div class="modal-header">
            <h5 class="modal-title">Edit Kriteria</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="id" id="editId">
            <div class="mb-3">
              <label class="form-label">Kode Kriteria</label>
              <input type="text" name="kode_kriteria" id="editKode" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Nama Kriteria</label>
              <input type="text" name="nama_kriteria" id="editNama" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Jenis Kriteria</label>
              <select name="jenis" id="editJenis" class="form-select" required>
                <option value="benefit">Benefit</option>
                <option value="cost">Cost</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Satuan</label>
              <input type="text" name="satuan" id="editSatuan" class="form-control" required>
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
</div>

<?php include '../includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var editModal = document.getElementById('editModal');
  if (editModal) {
    editModal.addEventListener('show.bs.modal', function(event) {
      var button = event.relatedTarget;
      document.getElementById('editId').value = button.getAttribute('data-id');
      document.getElementById('editKode').value = button.getAttribute('data-kode');
      document.getElementById('editNama').value = button.getAttribute('data-nama');
      document.getElementById('editJenis').value = button.getAttribute('data-jenis');
      document.getElementById('editSatuan').value = button.getAttribute('data-satuan');
    });
  }
});
</script>
