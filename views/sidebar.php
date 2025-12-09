<?php $menuConfig = loadMenuConfig(); ?>
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
  <div class="position-sticky pt-4 pb-3">
    <div class="px-3 mb-4">
      <div class="d-flex align-items-center">
        <div class="bg-primary bg-opacity-10 d-inline-flex justify-content-center align-items-center rounded-circle me-2" style="width: 36px; height: 36px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-grid text-primary" viewBox="0 0 16 16">
            <path d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5v-3zM2.5 2a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 8 5.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zM1 10.5A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 8 13.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3z"/>
          </svg>
        </div>
        <span class="fw-bold text-dark">Main Menu</span>
      </div>
    </div>
    
    
    <ul class="nav flex-column px-3">
      <?php foreach ($menuConfig['modules'] as $module => $config): ?>
        <?php if (userCanAccess($config['allowed_roles'])): ?>
          <li class="nav-item mb-1">
            <a class="nav-link d-flex align-items-center rounded-2 px-3 py-2 <?= ($_GET['page'] ?? '') === $module ? 'active bg-primary text-white' : 'text-dark' ?>" 
               href="../<?= htmlspecialchars($module) ?>/index.php">
              <?php
              // Icon mapping berdasarkan nama module
              $icons = [
                'dashboard' => 'bi-speedometer2',
                'produk' => 'bi-box-seam',
                'kategori' => 'bi-tags',
                'pelanggan' => 'bi-people',
                'sales' => 'bi-cart-check',
                'pesanan' => 'bi-boxes',
                'laporan' => 'bi-graph-up',
                'users' => 'bi-person-gear',
                'settings' => 'bi-gear'
              ];
              $icon = $icons[$module] ?? 'bi-circle';
              ?>
              <i class="bi <?= $icon ?> me-2"></i>
              <?= htmlspecialchars($config['label']) ?>
            </a>
          </li>
        <?php endif; ?>
      <?php endforeach; ?>

      <li class="nav-item mt-3">
        <a class="nav-link d-flex align-items-center rounded-2 px-3 py-2 text-danger" href="../logout.php">
          <i class="bi bi-box-arrow-right me-2"></i>
          Logout
        </a>
      </li>
    </ul>
  </div>
</nav>

<style>
  #sidebarMenu {
    background-color: #ffffff;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.06);
    border-right: 1px solid #e2e8f0;
  }
  #sidebarMenu .nav-link {
    color: #4a5568;
    font-weight: 500;
    transition: all 0.2s ease;
  }
  #sidebarMenu .nav-link:hover {
    background-color: #ebf4ff;
    color: #2563eb;
  }
  #sidebarMenu .nav-link.active {
    background: linear-gradient(135deg, #667eea, #764ba2) !important;
    color: white !important;
  }
  #sidebarMenu .nav-link.active i {
    opacity: 1 !important;
  }
</style>