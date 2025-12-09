<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin']);
require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('index.php');

$stmt = mysqli_prepare($connection, "SELECT * FROM kategori WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) redirect('index.php');

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori'] ?? '');
    if (empty($nama)) {
        $error = "Nama kategori wajib diisi.";
    } else {
        $stmt = mysqli_prepare($connection, "UPDATE kategori SET nama_kategori = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $nama, $id);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Kategori berhasil diperbarui.";
        } else {
            if (mysqli_errno($connection) == 1062) {
                $error = "Kategori tersebut sudah ada.";
            } else {
                $error = "Gagal memperbarui.";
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
      <h2>Edit Kategori</h2>
      <?php if ($error): ?>
        <?= showAlert($error, 'danger') ?>
      <?php endif; ?>
      <?php if ($success): ?>
        <?= showAlert($success, 'success') ?>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Nama Kategori*</label>
          <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($row['nama_kategori']) ?>" required>
        </div>
        <button type="submit" class="btn btn-warning">Perbarui</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
      </form>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>