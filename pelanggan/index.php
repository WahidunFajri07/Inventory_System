<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'user']);
require_once '../config/database.php';

$result = mysqli_query($connection, "SELECT * FROM pelanggan ORDER BY nama ASC");
?>

<?php include '../views/header.php'; ?>
<?php include '../views/topnav.php'; ?>
<div class="container-fluid">
  <div class="row">
    <?php include '../views/sidebar.php'; ?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Pelanggan</h2>
        <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'user'): ?>
          <a href="add.php" class="btn btn-primary">+ Tambah Pelanggan</a>
        <?php endif; ?>
      </div>

      <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="table-responsive">
          <table class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>Nama</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td><?= htmlspecialchars($row['nama']) ?></td>
                  <td><?= htmlspecialchars($row['telepon'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($row['alamat'] ?? '-') ?></td>
                  <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                      <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pelanggan ini?')">Hapus</a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="alert alert-info">Belum ada pelanggan.</div>
      <?php endif; ?>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>