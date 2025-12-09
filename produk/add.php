<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'manajer']);
require_once '../config/database.php';

// Ambil kategori
$kategori_result = mysqli_query($connection, "SELECT * FROM kategori");

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_produk'] ?? '');
    $nama = trim($_POST['nama_produk'] ?? '');
    $kategori_id = (int)($_POST['kategori_id'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);
    $harga = (float)($_POST['harga'] ?? 0);

    if (empty($kode) || empty($nama) || $harga <= 0) {
        $error = "Kode, nama, dan harga wajib diisi.";
    } else {
        $stmt = mysqli_prepare($connection, 
            "INSERT INTO produk(kode_produk, nama_produk, kategori_id, stok, harga) VALUES(?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssiid", $kode, $nama, $kategori_id, $stok, $harga);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Produk berhasil ditambahkan.";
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
      <h2>Tambah Produk</h2>
      <?php if ($error): ?>
        <?= showAlert($error, 'danger') ?>
      <?php endif; ?>
      <?php if ($success): ?>
        <?= showAlert($success, 'success') ?>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
      <?php else: ?>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Kode Produk*</label>
            <input type="text" name="kode_produk" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Produk*</label>
            <input type="text" name="nama_produk" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori_id" class="form-select">
              <option value="0">-- Tanpa Kategori --</option>
              <?php while ($k = mysqli_fetch_assoc($kategori_result)): ?>
                <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control" value="0" min="0">
          </div>
          <div class="mb-3">
            <label class="form-label">Harga*</label>
            <input type="number" step="0.01" name="harga" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
      <?php endif; ?>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>