<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'user']);
require_once '../config/database.php';

// Ambil data untuk dropdown
$produk_result = mysqli_query($connection, "SELECT * FROM produk WHERE stok > 0");
$pelanggan_result = mysqli_query($connection, "SELECT * FROM pelanggan");

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pelanggan_id = (int)($_POST['pelanggan_id'] ?? 0);
    $produk_id = (int)($_POST['produk_id'] ?? 0);
    $jumlah = (int)($_POST['jumlah'] ?? 0);

    if (!$pelanggan_id || !$produk_id || $jumlah <= 0) {
        $error = "Semua field wajib diisi dengan valid.";
    } else {
        // Mulai transaksi
        mysqli_autocommit($connection, FALSE);
        $success = false;

        try {
            // Ambil harga dan stok saat ini
            $stmt = mysqli_prepare($connection, "SELECT harga, stok FROM produk WHERE id = ? FOR UPDATE");
            mysqli_stmt_bind_param($stmt, "i", $produk_id);
            mysqli_stmt_execute($stmt);
            $produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            mysqli_stmt_close($stmt);

            if (!$produk) {
                throw new Exception("Produk tidak ditemukan.");
            }

            if ($produk['stok'] < $jumlah) {
                throw new Exception("Stok tidak mencukupi. Stok tersedia: " . $produk['stok']);
            }

            $total = $produk['harga'] * $jumlah;
            $status = "Menunggu";

            // Simpan pesanan
            $stmt = mysqli_prepare($connection, 
                "INSERT INTO pesanan(pelanggan_id, produk_id, jumlah, total_harga, status) VALUES(?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt, "iidds", $pelanggan_id, $produk_id, $jumlah, $total, $status);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            // Kurangi stok
            $new_stok = $produk['stok'] - $jumlah;
            $stmt = mysqli_prepare($connection, "UPDATE produk SET stok = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ii", $new_stok, $produk_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            // Commit transaksi
            mysqli_commit($connection);
            $success = true;
            $message = "Pesanan berhasil dibuat dan stok diperbarui.";

        } catch (Exception $e) {
            mysqli_rollback($connection);
            $error = $e->getMessage();
        } finally {
            mysqli_autocommit($connection, TRUE);
        }

        if ($success) {
            $success = $message;
        }
    }
}
?>

<?php include '../views/header.php'; ?>
<?php include '../views/topnav.php'; ?>
<div class="container-fluid">
  <div class="row">
    <?php include '../views/sidebar.php'; ?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      <h2>Buat Pesanan Baru</h2>
      <?php if ($error): ?>
        <?= showAlert($error, 'danger') ?>
      <?php endif; ?>
      <?php if ($success): ?>
        <?= showAlert($success, 'success') ?>
        <a href="index.php" class="btn btn-secondary">Kembali ke Daftar</a>
      <?php else: ?>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Pelanggan*</label>
            <select name="pelanggan_id" class="form-select" required>
              <option value="">-- Pilih --</option>
              <?php while ($p = mysqli_fetch_assoc($pelanggan_result)): ?>
                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Produk*</label>
            <select name="produk_id" class="form-select" required>
              <option value="">-- Pilih --</option>
              <?php while ($pr = mysqli_fetch_assoc($produk_result)): ?>
                <option value="<?= $pr['id'] ?>" data-harga="<?= $pr['harga'] ?>" data-stok="<?= $pr['stok'] ?>">
                  <?= htmlspecialchars($pr['nama_produk']) ?> (Stok: <?= $pr['stok'] ?>)
                </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Jumlah*</label>
            <input type="number" name="jumlah" class="form-control" min="1" required>
          </div>
          <button type="submit" class="btn btn-primary">Buat Pesanan</button>
          <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
      <?php endif; ?>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>