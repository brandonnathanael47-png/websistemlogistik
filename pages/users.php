<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header('Location: dashboard');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_user') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';

        if (empty($username) || empty($password)) {
            $error = 'Username dan password harus diisi!';
        } elseif (strlen($username) < 3) {
            $error = 'Username minimal 3 karakter!';
        } elseif (strlen($password) < 6) {
            $error = 'Password minimal 6 karakter!';
        } else {
            $pdo = Database::getInstance();
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetchColumn() > 0) {
                $error = 'Username sudah digunakan!';
            } else {
                if (register($username, $password, $role)) {
                    $success = 'User berhasil ditambahkan!';
                } else {
                    $error = 'Gagal menambahkan user.';
                }
            }
        }
    } elseif ($action === 'update') {
        $id = $_POST['id'] ?? '';
        $role = $_POST['role'] ?? 'user';

        if ($id !== '' && (int)$id !== (int)$_SESSION['user_id']) {
            Database::getInstance()->prepare("UPDATE users SET role=? WHERE id=?")->execute([$role, $id]);
            $success = 'User berhasil diupdate';
        } elseif ((int)$id === (int)$_SESSION['user_id']) {
            $error = 'Tidak dapat mengubah role akun sendiri!';
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        if ($id !== '' && (int)$id !== (int)$_SESSION['user_id']) {
            Database::getInstance()->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
            $success = 'User berhasil dihapus!';
        } else {
            $error = 'Tidak dapat menghapus akun sendiri!';
        }
    }
}

$users = Database::getInstance()->query("SELECT id, username, role FROM users ORDER BY id")->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
  <?php include '../includes/topbar.php'; ?>
  <div class="p-3 p-md-4">
    <div class="modern-dashboard">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 class="fw-bold mb-1 text-dark">Manajemen User</h2>
          <p class="text-muted mb-0">Kelola akun pengguna sistem.</p>
        </div>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-warning"><?php echo $error; ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php endif; ?>

      <div class="modern-card mb-4">
        <h5 class="mb-3">Tambah User Baru</h5>
        <form method="POST">
          <input type="hidden" name="action" value="add_user">
          <div class="row g-3">
            <div class="col-12 col-md-4">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" required autofocus minlength="3" placeholder="Minimal 3 karakter">
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required minlength="6" placeholder="Minimal 6 karakter">
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label">Role</label>
              <select name="role" class="form-select">
                <option value="user">User</option>
                <option value="admin">Admin</option>
              </select>
            </div>
            <div class="col-12 col-md-2 d-flex align-items-end">
              <button type="submit" class="btn btn-primary w-100">Tambah</button>
            </div>
          </div>
        </form>
      </div>

      <div class="modern-card">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h5 class="mb-0">Daftar User</h5>
          <span class="badge bg-light text-dark border"><?php echo count($users); ?> user</span>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th style="width: 80px;">ID</th>
                <th>Username</th>
                <th>Role</th>
                <th style="width: 180px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
              <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['username']); ?></td>
                <td>
                  <span class="badge bg-<?php echo $u['role']==='admin' ? 'primary' : 'secondary'; ?>">
                    <?php echo ucfirst($u['role']); ?>
                  </span>
                </td>
                <td>
                  <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                    <button type="button"
                            class="btn btn-sm btn-outline-primary btn-edit-user"
                            data-bs-toggle="modal"
                            data-bs-target="#editUserModal"
                            data-id="<?php echo $u['id']; ?>"
                            data-role="<?php echo $u['role']; ?>"
                            data-username="<?php echo htmlspecialchars($u['username']); ?>">
                      <i class="bi bi-pencil me-1"></i>Edit
                    </button>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin menghapus user?')">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger ms-1"><i class="bi bi-trash me-1"></i>Hapus</button>
                    </form>
                  <?php else: ?>
                    <span class="text-muted small">(Akun aktif)</span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="action" value="update">
        <div class="modal-header">
          <h5 class="modal-title">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="editUserId">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" value="<?php echo htmlspecialchars($u['username'] ?? ''); ?>" class="form-control" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" id="editUserRole" class="form-select">
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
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
  var modal = document.getElementById('editUserModal');
  if (modal) {
    modal.addEventListener('show.bs.modal', function(event) {
      var button = event.relatedTarget;
      document.getElementById('editUserId').value = button.getAttribute('data-id');
      document.getElementById('editUserRole').value = button.getAttribute('data-role');
    });
  }
});
</script>
