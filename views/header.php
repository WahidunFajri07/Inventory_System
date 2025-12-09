<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inventory System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* === FONT & BODY === */
    body {
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background-color: #f9fbfd;
      color: #2d3748;
    }

    /* === TOP NAVBAR === */
    .navbar {
      background: linear-gradient(90deg, #3b82f6, #2563eb);
      box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2);
    }
    .navbar-brand {
      font-weight: 700;
      font-size: 1.35rem;
      color: white !important;
      letter-spacing: -0.5px;
    }
    .nav-link.text-white {
      font-weight: 500;
      color: rgba(255, 255, 255, 0.95) !important;
      transition: color 0.2s;
    }
    .nav-link.text-white:hover {
      color: white !important;
    }

    /* === SIDEBAR === */
    #sidebarMenu {
      background-color: #ffffff;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.06);
      border-right: 1px solid #e2e8f0;
    }
    #sidebarMenu .nav-link {
      color: #4a5568;
      font-weight: 500;
      padding: 0.75rem 1.25rem;
      border-radius: 0.5rem;
      margin-bottom: 0.35rem;
      transition: all 0.25s ease;
    }
    #sidebarMenu .nav-link:hover,
    #sidebarMenu .nav-link.active {
      background-color: #ebf4ff;
      color: #2563eb;
    }

    /* === MAIN CONTENT === */
    main {
      background-color: #ffffff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
      padding: 1.75rem;
      margin-top: 1.25rem;
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
      main {
        margin-top: 1.5rem;
        padding: 1.25rem;
        border-radius: 10px;
      }
      .navbar-brand {
        font-size: 1.2rem;
      }
    }
  </style>
</head>
<body>