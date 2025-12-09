<?php
// project_root/index.php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();
require_once __DIR__ . '/lib/auth.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Redirect ke dashboard baru
header('Location: dashboard/index.php');
exit();
?>