<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'user']);
require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('index.php');

$stmt = mysqli_prepare($connection, "SELECT * FROM pelanggan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$row) redirect('index.php');

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if (empty($nama)) {
        $error = "Nama wajib diisi.";
    } else {
        $stmt = mysqli_prepare($connection, "UPDATE pelanggan SET nama = ?, telepon = ?, alamat = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $nama, $telepon, $alamat, $id);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Pelanggan berhasil diperbarui.";
        } else {
            $error = "Gagal memperbarui.";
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
      <h2>Edit Pelanggan</h2>
      <?php if ($error): ?>
        <?= showAlert($error, 'danger') ?>
      <?php endif; ?>
      <?php if ($success): ?>
        <?= showAlert($success, 'success') ?>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Nama*</label>
          <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Telepon</label>
          <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($row['telepon']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($row['alamat']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning">Perbarui</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
      </form>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>