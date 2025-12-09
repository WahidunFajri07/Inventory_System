<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();
require_once 'lib/auth.php';
require_once 'lib/functions.php';

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Invalid request. CSRF token mismatch.');
    }

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if (empty($username) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $passwordErrors = validatePassword($password, true);
        if (!empty($passwordErrors)) {
            $error = implode('', $passwordErrors);
        } else {
            if (registerUser($username, $password, $role)) {
                $success = "Registration successful! You can now log in.";
            } else {
                $error = "Username already exists or registration failed.";
            }
        }
    }
}

$csrfToken = generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register — Inventory System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #f0f4f8 0%, #e6eef7 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', system-ui, sans-serif;
    }
    .register-card {
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(0, 0, 0, 0.06);
    }
    .register-header {
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 8px;
    }
    .register-subtitle {
      color: #64748b;
      font-size: 0.95rem;
      margin-bottom: 1.5rem;
    }
    .form-control:focus {
      border-color: #10b981;
      box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25);
    }
    .form-label {
      font-weight: 600;
      color: #334155;
    }
    .form-text {
      font-size: 0.85rem;
      color: #64748b;
    }
    .btn-success {
      background-color: #10b981;
      border-color: #10b981;
      font-weight: 600;
      padding: 0.65rem;
    }
    .btn-success:hover {
      background-color: #059669;
      border-color: #059669;
    }
    .register-footer a {
      color: #3b82f6;
      text-decoration: none;
      font-weight: 500;
    }
    .register-footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container d-flex justify-content-center align-items-center min-vh-100 px-3">
    <div class="card register-card p-4 p-md-5" style="width: 100%; max-width: 420px;">
      <div class="text-center mb-4">
        <div class="bg-success bg-opacity-10 d-inline-flex justify-content-center align-items-center rounded-circle mb-3" style="width: 60px; height: 60px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-person-plus text-success" viewBox="0 0 16 16">
            <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a1 1 0 0 0 1-1v-1h1a1 1 0 0 0 0-2h-1v-1a1 1 0 0 0-2 0v1h-1a1 1 0 0 0 0 2h1v1a1 1 0 0 0 1 1z"/>
          </svg>
        </div>
        <h2 class="register-header">Create Account</h2>
        <p class="register-subtitle">Fill in your details to get started</p>
      </div>

      <?php if($error): ?>
        <?php showAlert($error, 'danger'); ?>
      <?php endif; ?>
      <?php if($success): ?>
        <?php showAlert($success, 'success'); ?>
      <?php endif; ?>

      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES) ?>">

        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" id="username" name="username" class="form-control form-control-lg" placeholder="Enter your username" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-control form-control-lg" placeholder="password" required>
          <div class="form-text">
            Must be 8+ chars, with uppercase, lowercase, and number.
          </div>
        </div>

        <div class="mb-4">
          <label for="role" class="form-label">Role</label>
          <select id="role" name="role" class="form-select form-select-lg">
            <option value="admin">Admin</option>
            <option value="manajer">Manajer</option>
            <option value="user">User (Sales/Kasir)</option>
          </select>
        </div>

        <button type="submit" class="btn btn-success w-100 btn-lg">Create Account</button>
      </form>

      <div class="text-center mt-4 register-footer">
        <p class="mb-0">Already have an account? <a href="login.php">Sign in</a></p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>