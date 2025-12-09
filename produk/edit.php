<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'manajer']); // Sesuai akses di menu.json
require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('index.php');

// Ambil data produk + kategori
$stmt = mysqli_prepare($connection, "
    SELECT p.*, k.nama_kategori 
    FROM produk p 
    LEFT JOIN kategori k ON p.kategori_id = k.id 
    WHERE p.id = ?
");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$produk) redirect('index.php');

// Ambil semua kategori untuk dropdown
$kategori_result = mysqli_query($connection, "SELECT * FROM kategori");

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_produk'] ?? '');
    $nama = trim($_POST['nama_produk'] ?? '');
    $kategori_id = (int)($_POST['kategori_id'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);
    $harga = (float)($_POST['harga'] ?? 0);

    if (empty($kode) || empty($nama) || $harga <= 0) {
        $error = "Kode, nama, dan harga wajib diisi dengan valid.";
    } else {
        // Jika kategori_id = 0, simpan sebagai NULL
        $kategori_id_db = ($kategori_id > 0) ? $kategori_id : null;

        $stmt = mysqli_prepare($connection, 
            "UPDATE produk SET kode_produk = ?, nama_produk = ?, kategori_id = ?, stok = ?, harga = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssiiid", $kode, $nama, $kategori_id_db, $stok, $harga, $id);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Produk berhasil diperbarui.";
            // Refresh data
            mysqli_stmt_close($stmt);
            $stmt = mysqli_prepare($connection, "
                SELECT p.*, k.nama_kategori 
                FROM produk p 
                LEFT JOIN kategori k ON p.kategori_id = k.id 
                WHERE p.id = ?
            ");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        } else {
            $error = "Gagal memperbarui: " . mysqli_error($connection);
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
      <h2>Edit Produk</h2>

      <?php if ($error): ?>
        <?= showAlert($error, 'danger') ?>
      <?php endif; ?>
      <?php if ($success): ?>
        <?= showAlert($success, 'success') ?>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Kode Produk*</label>
          <input type="text" name="kode_produk" class="form-control" value="<?= htmlspecialchars($produk['kode_produk']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama Produk*</label>
          <input type="text" name="nama_produk" class="form-control" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Kategori</label>
          <select name="kategori_id" class="form-select">
            <option value="0"<?= is_null($produk['kategori_id']) ? ' selected' : '' ?>>-- Tanpa Kategori --</option>
            <?php while ($k = mysqli_fetch_assoc($kategori_result)): ?>
              <option value="<?= $k['id'] ?>"<?= ($produk['kategori_id'] == $k['id']) ? ' selected' : '' ?>>
                <?= htmlspecialchars($k['nama_kategori']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Stok</label>
          <input type="number" name="stok" class="form-control" value="<?= $produk['stok'] ?>" min="0">
        </div>
        <div class="mb-3">
          <label class="form-label">Harga*</label>
          <input type="number" step="0.01" name="harga" class="form-control" value="<?= $produk['harga'] ?>" required>
        </div>
        <button type="submit" class="btn btn-warning">Perbarui</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
      </form>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>