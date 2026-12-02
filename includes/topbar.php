<header class="topbar no-print">
  <div class="d-flex align-items-center justify-content-between px-3 py-2">
    <div class="d-flex align-items-center gap-2">
      <button class="btn d-md-none" id="mobileToggle" aria-label="Menu" type="button" style="
        display:inline-flex !important;
        background:rgba(59,130,246,0.15);
        border:1px solid rgba(59,130,246,0.3);
        color:#93c5fd;
        padding:8px 12px;
        border-radius:8px;
        cursor:pointer;
      ">
        <i class="bi bi-list"></i>
      </button>
      <div class="brand-pill d-none d-md-inline-flex align-items-center" style="
        background:linear-gradient(135deg,rgba(59,130,246,0.2),rgba(6,182,212,0.15));
        border:1px solid rgba(59,130,246,0.25);
        color:#e0f2fe;
        padding:6px 16px;
        border-radius:9999px;
        font-weight:700;
        font-size:12px;
        letter-spacing:0.5px;
        text-shadow:0 0 8px rgba(59,130,246,0.5);
        box-shadow:0 0 12px rgba(59,130,246,0.1);
      ">
        <i class="bi bi-shield-exclamation me-1"></i> BPBD Kabupaten Minahasa
      </div>
    </div>
    <div class="d-flex align-items-center gap-3">
      <span style="color:#94a3b8;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;" class="d-none d-md-inline">
        <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>
      </span>
      <a href="logout" class="btn-logout">
        <i class="bi bi-box-arrow-right me-1"></i> <span class="d-none d-sm-inline">Logout</span>
      </a>
    </div>
  </div>
</header>
