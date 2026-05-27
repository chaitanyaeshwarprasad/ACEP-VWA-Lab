<div class="admin-sidebar">
  <div class="brand-logo mb-4">
    ACEP ADMIN
  </div>

  <div class="sidebar-section">Storefront</div>
  <a href="index.php" class="sidebar-link <?php if(basename($_SERVER['PHP_SELF'])==='index.php') echo 'active';?>">
    <i class="bi bi-speedometer2"></i> Dashboard
  </a>
  <a href="products.php" class="sidebar-link <?php if(basename($_SERVER['PHP_SELF'])==='products.php') echo 'active';?>">
    <i class="bi bi-box-seam"></i> Products
  </a>
  <a href="orders.php" class="sidebar-link <?php if(basename($_SERVER['PHP_SELF'])==='orders.php') echo 'active';?>">
    <i class="bi bi-bag-check"></i> Orders
  </a>
  <a href="users.php" class="sidebar-link <?php if(basename($_SERVER['PHP_SELF'])==='users.php') echo 'active';?>">
    <i class="bi bi-people"></i> Customers
  </a>

  <div class="sidebar-section">System Tools</div>
  <a href="file_manager.php" class="sidebar-link <?php if(basename($_SERVER['PHP_SELF'])==='file_manager.php') echo 'active';?>">
    <i class="bi bi-folder2-open"></i> File Manager
  </a>
  <a href="fetch_image.php" class="sidebar-link <?php if(basename($_SERVER['PHP_SELF'])==='fetch_image.php') echo 'active';?>">
    <i class="bi bi-cloud-arrow-down"></i> Image Fetcher
  </a>
  <a href="network_tools.php" class="sidebar-link <?php if(basename($_SERVER['PHP_SELF'])==='network_tools.php') echo 'active';?>">
    <i class="bi bi-broadcast"></i> Network Tools
  </a>

  <div class="sidebar-section">Account</div>
  <a href="<?php echo BASE_URL; ?>index.php" class="sidebar-link">
    <i class="bi bi-shop"></i> View Store
  </a>
  <a href="<?php echo BASE_URL; ?>user/profile.php" class="sidebar-link">
    <i class="bi bi-person-gear"></i> Profile Settings
  </a>
  <a href="<?php echo BASE_URL; ?>user/logout.php" class="sidebar-link text-danger">
    <i class="bi bi-box-arrow-right"></i> Logout
  </a>

  <div class="mt-auto p-4">
    <div class="premium-card p-3 rounded-4" style="background:rgba(255,255,255,0.03)">
      <div class="d-flex align-items-center gap-2 mb-1">
        <div style="width:8px; height:8px; border-radius:50%; background:var(--success)"></div>
        <span class="small fw-700" style="font-size:11px;"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></span>
      </div>
      <div class="text-muted" style="font-size:10px;">ID: #<?php echo $_SESSION['user_id'] ?? 1; ?> · System Online</div>
    </div>
  </div>
</div>


