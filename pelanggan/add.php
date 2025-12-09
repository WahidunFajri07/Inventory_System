<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'user']);
require_once '../config/database.php';

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if (empty($nama)) {
        $error = "Nama pelanggan wajib diisi.";
    } else {
        $stmt = mysqli_prepare($connection, "INSERT INTO pelanggan(nama, telepon, alamat) VALUES(?,?,?)");
        mysqli_stmt_bind_param($stmt, "sss", $nama, $telepon, $alamat);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Pelanggan berhasil ditambahkan.";
        } else {
            $error = "Gagal menyimpan: " . mysqli_error($connection);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<?php include '../views/header.php'; ?>
<?php include '../views/topnav.php'; ?>
<div class="container-fluid">
  <div class="row">
    <?php include '../views/sidebar.php'; ?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      <h2>Tambah Pelanggan</h2>
      <?php if ($error): ?>
        <?= showAlert($error, 'danger') ?>
      <?php endif; ?>
      <?php if ($success): ?>
        <?= showAlert($success, 'success') ?>
        <a href="index.php" class="btn btn-secondary">Kembali ke Daftar</a>
      <?php else: ?>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Nama*</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3"></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
      <?php endif; ?>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>