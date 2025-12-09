<nav class="navbar navbar-custom sticky-top flex-md-nowrap shadow">
  <div class="container-fluid">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">
      <i class="bi bi-box-seam me-2"></i>InventoryApp
    </a>
    <div class="navbar-nav">
      <div class="nav-item text-nowrap">
        <span class="nav-link px-3">
          <i class="bi bi-person-circle me-2"></i>Hello, <?= $_SESSION['username'] ?? 'User'; ?>
        </span>
      </div>
    </div>
  </div>
</nav>