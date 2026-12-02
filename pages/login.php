<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (login($username, $password)) {
        header('Location: dashboard');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}

$bodyClass = 'login-body';
?>
<?php include '../includes/header.php'; ?>

<style>
  #loginPage {
    position: fixed;
    inset: 0;
    z-index: 0;
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 55%, #0f172a 100%);
  }
  .login-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.0);
  }

  .login-card-wrap {
    position: relative;
    z-index: 10;
    width: 100%;
    max-width: 420px;
    padding: 20px;
  }
  .login-card {
    background: rgba(15, 23, 42, 0.75);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(59, 130, 246, 0.35);
    border-radius: 22px;
    padding: 32px 26px;
    box-shadow: 0 30px 90px rgba(0,0,0,0.35), 0 0 0 1px rgba(59,130,246,0.25), 0 0 80px rgba(59,130,246,0.2);
    position: relative;
    overflow: hidden;
  }
  .login-card-topline {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #3b82f6, #06b6d4, #8b5cf6);
    opacity: 0.9;
  }
  .login-logo {
    width: 72px;
    height: 72px;
    margin: 0 auto 18px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(59,130,246,0.35);
    border-radius: 18px;
    display: grid;
    place-items: center;
    box-shadow: 0 0 40px rgba(59,130,246,0.35);
    padding: 10px;
  }
  .login-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
  }
  .login-title {
    font-weight: 800;
    letter-spacing: -0.4px;
    color: #f8fafc;
    text-shadow: 0 2px 12px rgba(0,0,0,0.6);
  }
  .login-subtitle {
    font-size: 12px;
    color: #cbd5e1;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.6px;
    text-shadow: 0 1px 8px rgba(0,0,0,0.6);
  }
  .login-label {
    font-weight: 700;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #e2e8f0;
    margin-bottom: 6px;
    text-shadow: 0 1px 4px rgba(0,0,0,0.4);
  }
  .login-input {
    border-radius: 12px;
    background: rgba(15, 23, 42, 0.55);
    border: 1px solid rgba(59,130,246,0.25);
    color: #f1f5f9;
    padding: 12px 14px;
    font-size: 15px;
    backdrop-filter: blur(6px);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.04);
  }
  .login-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59,130,246,0.2), 0 0 20px rgba(59,130,246,0.25);
    background: rgba(15, 23, 42, 0.75);
    outline: none;
    color: #fff;
  }
  .login-input::placeholder { color: #94a3b8; }
  .login-btn {
    width: 100%;
    padding: 12px;
    font-size: 15px;
    font-weight: 700;
    border-radius: 12px;
    color: #fff;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: 1px solid #3b82f6;
    box-shadow: 0 10px 30px rgba(59,130,246,0.45);
    transition: all 0.2s ease;
  }
  .login-btn:hover {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    box-shadow: 0 14px 36px rgba(59,130,246,0.55);
    transform: translateY(-1px);
  }
  .login-footer {
    text-align: center;
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid rgba(255,255,255,0.08);
    color: #cbd5e1;
    font-size: 13px;
    text-shadow: 0 1px 4px rgba(0,0,0,0.4);
  }
  .login-footer a {
    color: #93c5fd;
    font-weight: 700;
    text-decoration: none;
    text-shadow: 0 1px 6px rgba(0,0,0,0.5);
  }
  .login-footer a:hover { color: #bfdbfe; }

  .alert-danger {
    background: rgba(239, 68, 68, 0.18);
    border: 1px solid rgba(239, 68, 68, 0.35);
    color: #fecaca;
    border-radius: 12px;
    padding: 10px 14px;
    font-size: 14px;
    margin-bottom: 14px;
    text-shadow: 0 1px 4px rgba(0,0,0,0.3);
  }

  .login-bg {
    margin-left: 0 !important;
    background: transparent !important;
  }
</style>

<div id="loginPage">
  <div class="login-overlay"></div>
</div>



<div class="main-content login-bg" style="display:flex;align-items:center;justify-content:center;min-height:100vh;">
  <div class="login-card-wrap">
    <div class="login-card">
      <div class="login-card-topline"></div>

      <div class="text-center mb-4">
        <div class="login-logo">
          <img src="assets/img/LOGO-BPBD.png" alt="BPBD" onerror="this.style.display='none';this.nextElementSibling.style.display='grid';">
          <i class="bi bi-shield-exclamation" style="display:none;font-size:28px;color:#93c5fd;"></i>
        </div>
         <h4 class="login-title mb-1">SPK AHP-TOPSIS - BPBD</h4>
        <p class="login-subtitle">BPBD Kabupaten Minahasa</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label login-label">Username</label>
          <input type="text" name="username" class="form-control login-input" required autofocus placeholder="Masukkan username" autocomplete="username">
        </div>
        <div class="mb-4">
          <label class="form-label login-label">Password</label>
          <input type="password" name="password" class="form-control login-input" required placeholder="Masukkan password" autocomplete="current-password">
        </div>
        <button type="submit" class="btn login-btn">
          <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
      </form>

      <div class="login-footer">
        Belum punya akun? <a href="register">Daftar di sini</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
