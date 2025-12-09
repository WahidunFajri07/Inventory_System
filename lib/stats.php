<?php
if (!defined('ACCESS_ALLOWED')) {
    die('Direct access not permitted.');
}

function getTotalProduk() {
    global $connection;
    $result = mysqli_query($connection, "SELECT COUNT(*) as total FROM produk");
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

function getTotalPelanggan() {
    global $connection;
    $result = mysqli_query($connection, "SELECT COUNT(*) as total FROM pelanggan");
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

function getTotalPesanan($status = null) {
    global $connection;
    if ($status) {
        $stmt = mysqli_prepare($connection, "SELECT COUNT(*) as total FROM pesanan WHERE status = ?");
        mysqli_stmt_bind_param($stmt, "s", $status);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $result = mysqli_query($connection, "SELECT COUNT(*) as total FROM pesanan");
    }
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

function getTotalPendapatan() {
    global $connection;
    $result = mysqli_query($connection, "
        SELECT SUM(total_harga) as total 
        FROM pesanan 
        WHERE status = 'Selesai'
    ");
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

function getPesananTerbaru($limit = 5) {
    global $connection;
    $stmt = mysqli_prepare($connection, "
        SELECT 
            ps.*,
            pl.nama as nama_pelanggan,
            pr.nama_produk
        FROM pesanan ps
        JOIN pelanggan pl ON ps.pelanggan_id = pl.id
        JOIN produk pr ON ps.produk_id = pr.id
        ORDER BY ps.tanggal DESC
        LIMIT ?
    ");
    mysqli_stmt_bind_param($stmt, "i", $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $result;
}

function getStatusBadgeClass($status) {
    $badges = [
        'Menunggu' => 'bg-warning',
        'Disetujui' => 'bg-info',
        'Ditolak' => 'bg-danger',
        'Selesai' => 'bg-success'
    ];
    return $badges[$status] ?? 'bg-secondary';
}