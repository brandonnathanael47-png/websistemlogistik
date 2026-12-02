<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } elseif (strlen($username) < 3) {
        $error = 'Username minimal 3 karakter!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $confirmPassword) {
        $error = 'Konfirmasi password tidak cocok!';
    } else {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'Username sudah digunakan!';
        } else {
            if (register($username, $password, 'user')) {
                $success = 'Registrasi berhasil! Silakan <a href="login">login</a>.';
            } else {
                $error = 'Registrasi gagal. Silakan coba lagi.';
            }
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="main-content" style="display:flex;align-items:center;justify-content:center;min-height:100vh;">
  <div style="position:relative;z-index:10;width:100%;max-width:420px;padding:20px;">
    <div style="
      background: rgba(15, 23, 42, 0.85);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(139,92,246,0.15);
      border-radius: 20px;
      padding: 36px 28px;
      box-shadow: 0 24px 80px rgba(0,0,0,0.5), 0 0 0 1px rgba(139,92,246,0.08);
      position: relative;
      overflow: hidden;
    ">
      <!-- Top accent -->
      <div style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#8b5cf6,#3b82f6,#06b6d4);"></div>

      <!-- Icon -->
      <div style="text-align:center;margin-bottom:24px;">
        <div style="
          width: 68px; height: 68px;
          margin: 0 auto 16px;
          background: linear-gradient(135deg, rgba(139,92,246,0.2), rgba(59,130,246,0.15));
          border: 1px solid rgba(139,92,246,0.3);
          border-radius: 18px;
          display: grid;
          place-items: center;
          box-shadow: 0 0 30px rgba(139,92,246,0.2);
          font-size: 28px;
          color: #c4b5fd;
        ">
          <i class="bi bi-person-plus"></i>
        </div>
        <h4 style="font-weight:800;letter-spacing:-0.5px;color:#f1f5f9;margin-bottom:4px;">Daftar Akun Baru</h4>
        <p style="font-size:12px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:1.5px;">Buat akun untuk mengakses sistem</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-danger" style="margin-bottom:16px;"><?php echo $error; ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert-success" style="margin-bottom:16px;"><?php echo $success; ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required autofocus minlength="3" placeholder="Minimal 3 karakter" autocomplete="username">
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required minlength="6" placeholder="Minimal 6 karakter" autocomplete="new-password">
        </div>
        <div class="mb-4">
          <label class="form-label">Konfirmasi Password</label>
          <input type="password" name="confirm_password" class="form-control" required placeholder="Ulangi password" autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary" style="
          width:100%;
          padding:12px;
          font-size:15px;
          background: linear-gradient(135deg, #8b5cf6, #7c3aed);
          border-color: #8b5cf6;
          box-shadow: 0 4px 20px rgba(139,92,246,0.3);
        ">
          <i class="bi bi-person-check me-2"></i>Daftar
        </button>
      </form>

      <p style="text-align:center;margin-top:20px;padding-top:16px;border-top:1px solid rgba(255,255,255,0.05);color:#64748b;font-size:13px;">
        Sudah punya akun? <a href="login" style="color:#c4b5fd;font-weight:600;">Login di sini</a>
      </p>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
