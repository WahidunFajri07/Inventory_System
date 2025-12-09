<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'manajer']);
require_once '../config/database.php';

// Hanya tampilkan pesanan dengan status "Selesai"
$result = mysqli_query($connection, "
  SELECT pesanan.*, pelanggan.nama AS nama_pelanggan, produk.nama_produk
  FROM pesanan
  JOIN pelanggan ON pesanan.pelanggan_id = pelanggan.id
  JOIN produk ON pesanan.produk_id = produk.id
  WHERE pesanan.status = 'Selesai'
  ORDER BY pesanan.tanggal DESC
");
?>

<?php include '../views/header.php'; ?>
<?php include '../views/topnav.php'; ?>
<div class="container-fluid">
  <div class="row">
    <?php include '../views/sidebar.php'; ?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      <h2>Laporan Penjualan</h2>
      <p class="text-muted">Hanya menampilkan transaksi dengan status <strong>Selesai</strong>.</p>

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
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                  <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                  <td><?= (int)$row['jumlah'] ?></td>
                  <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                  <td><span class="badge bg-success"><?= htmlspecialchars($row['status']) ?></span></td>
                  <td><?= date('d M Y H:i', strtotime($row['tanggal'])) ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="alert alert-info">Belum ada transaksi yang selesai.</div>
      <?php endif; ?>
    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>