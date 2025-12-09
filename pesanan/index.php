<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'manajer', 'user']);
require_once '../config/database.php';

$result = mysqli_query($connection, "
  SELECT pesanan.*, pelanggan.nama AS nama_pelanggan, produk.nama_produk
  FROM pesanan
  JOIN pelanggan ON pesanan.pelanggan_id = pelanggan.id
  JOIN produk ON pesanan.produk_id = produk.id
  ORDER BY pesanan.tanggal DESC
");
?>

<?php include '../views/header.php'; ?>
<?php include '../views/topnav.php'; ?>
<div class="container-fluid">
  <div class="row">
    <?php include '../views/sidebar.php'; ?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Pesanan</h2>
        <?php if (in_array($_SESSION['role'], ['admin', 'user'])): ?>
          <a href="add.php" class="btn btn-primary">+ Buat Pesanan</a>
        <?php endif; ?>
      </div>

      <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                  <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                  <td><?= $row['jumlah'] ?></td>
                  <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                  <td>
                    <span class="badge bg-<?= 
                      $row['status'] === 'Selesai' ? 'success' : 
                      ($row['status'] === 'Ditolak' ? 'danger' : 'warning') 
                    ?>"><?= $row['status'] ?></span>
                  </td>
                  <td><?= date('d M Y H:i', strtotime($row['tanggal'])) ?></td>
                  <td>
                    <?php if ($_SESSION['role'] === 'manajer' || $_SESSION['role'] === 'admin'): ?>
                      <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Setujui/Edit</a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="alert alert-info">Belum ada pesanan.</div>
      <?php endif; ?>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>