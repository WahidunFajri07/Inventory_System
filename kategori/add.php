<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin']);
require_once '../config/database.php';

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori'] ?? '');

    if (empty($nama)) {
        $error = "Nama kategori wajib diisi.";
    } else {
        $stmt = mysqli_prepare($connection, "INSERT INTO kategori(nama_kategori) VALUES(?)");
        mysqli_stmt_bind_param($stmt, "s", $nama);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Kategori berhasil ditambahkan.";
        } else {
            if (mysqli_errno($connection) == 1062) {
                $error = "Kategori tersebut sudah ada.";
            } else {
                $error = "Gagal menyimpan: " . mysqli_error($connection);
            }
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
      <h2>Tambah Kategori</h2>
      <?php if ($error): ?>
        <?= showAlert($error, 'danger') ?>
      <?php endif; ?>
      <?php if ($success): ?>
        <?= showAlert($success, 'success') ?>
        <a href="index.php" class="btn btn-secondary">Kembali ke Daftar</a>
      <?php else: ?>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Nama Kategori*</label>
            <input type="text" name="nama_kategori" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
      <?php endif; ?>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>