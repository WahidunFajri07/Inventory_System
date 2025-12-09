<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin']); // Hanya admin yang boleh menghapus
require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);

// Validasi: ID harus positif
if ($id <= 0) {
    redirect('index.php');
}

// Cek apakah produk digunakan di tabel pesanan (aktif atau selesai)
$checkStmt = mysqli_prepare($connection, "SELECT id FROM pesanan WHERE produk_id = ? LIMIT 1");
mysqli_stmt_bind_param($checkStmt, "i", $id);
mysqli_stmt_execute($checkStmt);
$used = mysqli_stmt_get_result($checkStmt);
mysqli_stmt_close($checkStmt);

if (mysqli_num_rows($used) > 0) {
    // Tampilkan pesan error via session flash (opsional, tapi direkomendasikan)
    $_SESSION['error'] = "Tidak dapat menghapus produk yang sudah pernah dipesan.";
    redirect('index.php');
}

// Lakukan penghapusan
$stmt = mysqli_prepare($connection, "DELETE FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Opsional: set pesan sukses
$_SESSION['success'] = "Produk berhasil dihapus.";

redirect('index.php');
?>