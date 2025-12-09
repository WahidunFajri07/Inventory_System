<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'manajer']);
require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('index.php');

$stmt = mysqli_prepare($connection, "
  SELECT pesanan.*, pelanggan.nama AS nama_pelanggan, produk.nama_produk
  FROM pesanan
  JOIN pelanggan ON pesanan.pelanggan_id = pelanggan.id
  JOIN produk ON pesanan.produk_id = produk.id
  WHERE pesanan.id = ?
");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$pesanan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$pesanan) redirect('index.php');

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? $pesanan['status'];
    if (in_array($status, ['Menunggu', 'Disetujui', 'Ditolak', 'Selesai'])) {
        $stmt = mysqli_prepare($connection, "UPDATE pesanan SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Status pesanan berhasil diperbarui.";
        } else {
            $error = "Gagal memperbarui status.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $error = "Status tidak valid.";
    }
}
?>

<?php include '../views/header.php'; ?>
<?php include '../views/topnav.php'; ?>
<div class="container-fluid">
  <div class="row">
    <?php include '../views/sidebar.php'; ?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      <h2>Edit Status Pesanan</h2>
      <?php if ($error): ?>
        <?= showAlert($error, 'danger') ?>
      <?php endif; ?>
      <?php if ($success): ?>
        <?= showAlert($success, 'success') ?>
      <?php endif; ?>

      <div class="card mb-3">
        <div class="card-body">
          <p><strong>Pelanggan:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan']) ?></p>
          <p><strong>Produk:</strong> <?= htmlspecialchars($pesanan['nama_produk']) ?></p>
          <p><strong>Jumlah:</strong> <?= $pesanan['jumlah'] ?></p>
          <p><strong>Total:</strong> Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?></p>
          <p><strong>Status Saat Ini:</strong> <?= $pesanan['status'] ?></p>
        </div>
      </div>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Ubah Status</label>
          <select name="status" class="form-select">
            <option value="Menunggu"<?= $pesanan['status'] === 'Menunggu' ? ' selected' : '' ?>>Menunggu</option>
            <option value="Disetujui"<?= $pesanan['status'] === 'Disetujui' ? ' selected' : '' ?>>Disetujui</option>
            <option value="Ditolak"<?= $pesanan['status'] === 'Ditolak' ? ' selected' : '' ?>>Ditolak</option>
            <option value="Selesai"<?= $pesanan['status'] === 'Selesai' ? ' selected' : '' ?>>Selesai</option>
          </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan Status</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
      </form>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>