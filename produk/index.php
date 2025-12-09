<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'manajer', 'user']);
require_once '../config/database.php';

$result = mysqli_query($connection, "
  SELECT p.*, k.nama_kategori 
  FROM produk p 
  LEFT JOIN kategori k ON p.kategori_id = k.id 
  ORDER BY p.id DESC
");
?>

<?php include '../views/header.php'; ?>
<?php include '../views/topnav.php'; ?>
<div class="container-fluid">
  <div class="row">
    <?php include '../views/sidebar.php'; ?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Produk</h2>
        <?php if (in_array($_SESSION['role'], ['admin', 'manajer'])): ?>
          <a href="add.php" class="btn btn-primary">+ Tambah Produk</a>
        <?php endif; ?>
      </div>

      <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="table-responsive">
          <table class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td><?= htmlspecialchars($row['kode_produk']) ?></td>
                  <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                  <td><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
                  <td><?= $row['stok'] ?></td>
                  <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                  <td>
                    <?php if (in_array($_SESSION['role'], ['admin', 'manajer', 'user'])): ?>
                      <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                      <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="alert alert-info">Belum ada produk.</div>
      <?php endif; ?>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>