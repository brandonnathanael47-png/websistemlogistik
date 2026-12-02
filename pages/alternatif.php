<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'Lokasi Terdampak';

$error = '';
$success = '';

$userId = (int) ($_SESSION['user_id'] ?? 0);


/* =========================
   TAMBAH DAN UPDATE
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'] ?? '';
    $nama = trim($_POST['nama_alternatif'] ?? '');

    if ($nama === '') {

        $error = 'Nama lokasi tidak boleh kosong.';

    } elseif (!$id) {

        $stmt = Database::getInstance()->prepare(
            "INSERT INTO alternatif 
             (user_id, nama_alternatif) 
             VALUES (?, ?)"
        );

        $stmt->execute([
            $userId,
            $nama
        ]);

        $success = 'Lokasi berhasil ditambahkan';

    } else {

        $stmt = Database::getInstance()->prepare(
            "UPDATE alternatif 
             SET nama_alternatif = ? 
             WHERE id_alternatif = ? 
             AND user_id = ?"
        );

        $stmt->execute([
            $nama,
            (int) $id,
            $userId
        ]);

        $success = 'Lokasi berhasil diupdate';
    }
}


/* =========================
   HAPUS
========================= */

if (isset($_GET['delete'])) {

    $idDelete = (int) $_GET['delete'];

    $stmt = Database::getInstance()->prepare(
        "DELETE FROM alternatif 
         WHERE id_alternatif = ? 
         AND user_id = ?"
    );

    $stmt->execute([
        $idDelete,
        $userId
    ]);

    header('Location: alternatif');
    exit;
}


/* =========================
   AMBIL DATA LOKASI
========================= */

$stmt = Database::getInstance()->prepare(
    "SELECT * FROM alternatif 
     WHERE user_id = ? 
     ORDER BY id_alternatif"
);

$stmt->execute([$userId]);

$alternatifData = $stmt->fetchAll();


/* =========================
   DATA EDIT
========================= */

$editData = null;

if (isset($_GET['edit'])) {

    $stmt = Database::getInstance()->prepare(
        "SELECT * FROM alternatif 
         WHERE id_alternatif = ? 
         AND user_id = ?"
    );

    $stmt->execute([
        (int) $_GET['edit'],
        $userId
    ]);

    $editData = $stmt->fetch();
}

?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
<div class="main-content">
  <?php include '../includes/topbar.php'; ?>

  <div class="container-fluid p-3 p-md-4" style="position:relative;z-index:1;">

    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h2 class="fw-bold" style="color:#f1f5f9;margin-bottom:4px;">
          Lokasi Terdampak
        </h2>

        <p style="color:#64748b;margin:0;">
          Kelola daftar lokasi bencana yang akan dievaluasi prioritas distribusi.
        </p>
      </div>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-warning mb-3">
        <?php echo $error; ?>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success mb-3">
        <?php echo $success; ?>
      </div>
    <?php endif; ?>


    <!-- FORM TAMBAH / EDIT -->
    <div class="modern-card mb-4">

      <div class="d-flex align-items-center justify-content-between mb-3">

        <h5 style="font-weight:700;color:#f1f5f9;margin:0;">
          <?php echo $editData ? 'Edit' : 'Tambah'; ?> Lokasi
        </h5>

        <button
          class="btn btn-sm btn-outline-secondary"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#formToggle">

          <i class="bi bi-chevron-down"></i>

        </button>

      </div>


      <div class="collapse show" id="formToggle">

        <form method="POST">

          <input
            type="hidden"
            name="id"
            value="<?php echo $editData['id_alternatif'] ?? ''; ?>">

          <div class="row g-3">

            <div class="col-12 col-md-8">

              <label class="form-label">
                Nama Lokasi
              </label>

              <input
                type="text"
                name="nama_alternatif"
                class="form-control"
                value="<?php echo htmlspecialchars($editData['nama_alternatif'] ?? ''); ?>"
                required
                placeholder="Contoh: Kelurahan A">

            </div>


            <div class="col-12 col-md-4 d-flex align-items-end gap-2">

              <button type="submit" class="btn btn-primary">

                <?php echo $editData ? 'Update' : 'Tambah'; ?>

              </button>


              <?php if ($editData): ?>

                <a href="alternatif" class="btn btn-outline-secondary">
                  Batal
                </a>

              <?php endif; ?>

            </div>

          </div>

        </form>

      </div>

    </div>


    <!-- TABEL DATA -->
    <div class="modern-card">

      <div class="d-flex align-items-center justify-content-between mb-3">

        <h5 style="font-weight:700;color:#f1f5f9;margin:0;">
          Data Lokasi
        </h5>

        <span
          class="badge"
          style="background:rgba(96,165,250,0.15);
          color:#60a5fa;
          border:1px solid rgba(96,165,250,0.2);">

          <?php echo count($alternatifData); ?> data

        </span>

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

                <td style="color:#000000">

                  #<?php echo $a['id_alternatif']; ?>

                </td>


                <td style="color:#000000;font-weight:500;">

                  <?php echo htmlspecialchars($a['nama_alternatif']); ?>

                </td>


                <td>

                  <a
                    href="alternatif?edit=<?php echo $a['id_alternatif']; ?>"
                    class="btn btn-sm btn-outline-primary">

                    <i class="bi bi-pencil me-1"></i>
                    Edit

                  </a>


                  <a
                    href="alternatif?delete=<?php echo $a['id_alternatif']; ?>"
                    class="btn btn-sm btn-outline-danger ms-1"
                    onclick="return confirm('Yakin menghapus?')">

                    <i class="bi bi-trash me-1"></i>
                    Hapus

                  </a>

                </td>

              </tr>

            <?php endforeach; ?>


            <?php if (empty($alternatifData)): ?>

              <tr>

                <td colspan="3" style="text-align:center;color:#000000">

                  Belum ada data lokasi.

                </td>

              </tr>

            <?php endif; ?>

          </tbody>

        </table>

      </div>

    </div>

  </div>

</div>

<?php include '../includes/footer.php'; ?>