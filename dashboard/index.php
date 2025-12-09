<?php
define('ACCESS_ALLOWED', true);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();

require_once '../lib/auth.php';
require_once '../lib/functions.php';
require_once '../lib/stats.php';
requireAuth();

// Hanya role yang diizinkan bisa akses modul dashboard
$allowedRoles = ['admin', 'manajer', 'user'];
if (!userCanAccess($allowedRoles)) {
    showAccessDenied($allowedRoles);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Inventory System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <style>
    body { background-color: #f8f9fa; }
    .stat-card {
      border-radius: 0.75rem;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
      transition: transform 0.2s;
    }
    .stat-card:hover {
      transform: translateY(-3px);
    }
    .welcome-banner {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 2rem;
      border-radius: 1rem;
      margin-bottom: 2rem;
      box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
    }
    .alert-card {
      border-left: 4px solid #4F46E5;
      background: #f0f4ff;
    }
  </style>
</head>
<body>

<?php include '../views/header.php'; ?>
<?php include '../views/topnav.php'; ?>
<div class="container-fluid">
  <div class="row">
    <?php include '../views/sidebar.php'; ?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

      <!-- Welcome Banner -->
      <div class="welcome-banner">
        <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['username']) ?>! 👋</h2>
        <p>Anda login sebagai <strong><?= getRoleLabel($_SESSION['role']) ?></strong></p>
        <p class="mt-2 mb-0">Tanggal: <?= date('d F Y') ?></p>
      </div>

      <?php if (in_array($_SESSION['role'], ['admin', 'manajer'])): ?>
        <?php
        $total_produk = getTotalProduk();
        $total_pelanggan = getTotalPelanggan();
        $total_pesanan = getTotalPesanan();
        $total_pendapatan = getTotalPendapatan();
        $pesanan_menunggu = getTotalPesanan('Menunggu');
        ?>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
          <div class="col-md-6 col-lg-3">
            <div class="stat-card bg-white p-3">
              <h6 class="text-muted">Total Produk</h6>
              <h4 class="mb-0"><?= $total_produk ?></h4>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="stat-card bg-white p-3">
              <h6 class="text-muted">Total Pelanggan</h6>
              <h4 class="mb-0"><?= $total_pelanggan ?></h4>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="stat-card bg-white p-3">
              <h6 class="text-muted">Pesanan Aktif</h6>
              <h4 class="mb-0"><?= $pesanan_menunggu ?></h4>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="stat-card bg-white p-3">
              <h6 class="text-muted">Pendapatan</h6>
              <h4 class="mb-0">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h4>
            </div>
          </div>
        </div>

        <!-- Recent Orders -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0">📦 Pesanan Terbaru</h5>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $pesanan_terbaru = getPesananTerbaru(5);
                  if (mysqli_num_rows($pesanan_terbaru) > 0):
                    while ($row = mysqli_fetch_assoc($pesanan_terbaru)):
                      $badgeClass = getStatusBadgeClass($row['status']);
                      ?>
                      <tr>
                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                        <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                        <td><?= $row['jumlah'] ?></td>
                        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                        <td><span class="badge <?= $badgeClass ?>"><?= $row['status'] ?></span></td>
                      </tr>
                    <?php endwhile;
                  else: ?>
                    <tr><td colspan="5" class="text-center py-3">Belum ada pesanan.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="alert alert-info">
          <h5>👋 Halo, <?= $_SESSION['username'] ?>!</h5>
          <p>Anda dapat mengakses menu di sidebar untuk mengelola data pesanan dan pelanggan.</p>
        </div>
      <?php endif; ?>

    </main>
  </div>
</div>
<?php include '../views/footer.php'; ?>
</body>
</html>