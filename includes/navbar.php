<?php
$cartCount = isLoggedIn() ? getCartCount() : 0;
$searchQuery = isset($_GET['q']) ? $_GET['q'] : '';
?>
<nav class="main-navbar">
  <div class="container d-flex align-items-center">
    
    <!-- Logo -->
    <a href="<?php echo BASE_URL; ?>index.php" class="brand-logo me-4">
      ACEP SHOP
    </a>

    <!-- Main Search Bar -->
    <div class="nav-search-wrap">
      <form action="<?php echo BASE_URL; ?>products/shop.php" method="GET" class="search-inner">
        <i class="bi bi-search"></i>
        <input type="text" name="q" placeholder="Search for hardware, gadgets, accessories..." value="<?php echo sanitize($searchQuery); ?>">
      </form>
    </div>

    <!-- Navigation Links -->
    <div class="nav-links ms-auto">
      <a href="<?php echo BASE_URL; ?>products/shop.php">STORE</a>
      <?php if (isLoggedIn()): ?>
        <div class="dropdown">
          <a href="#" class="dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
            <span class="d-none d-lg-inline"><?php echo sanitize($_SESSION['username']); ?></span>
            <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 0.8rem;">
              <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
            </div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end glass border-0 mt-3 p-2">
            <li><a class="dropdown-item py-2 px-3 rounded-2" href="<?php echo BASE_URL; ?>user/profile.php">My Profile</a></li>
            <li><a class="dropdown-item py-2 px-3 rounded-2" href="<?php echo BASE_URL; ?>user/orders.php">My Orders</a></li>
            <?php if (isAdmin()): ?>
              <li><hr class="dropdown-divider border-secondary opacity-25"></li>
              <li><a class="dropdown-item py-2 px-3 rounded-2 text-primary" href="<?php echo BASE_URL; ?>admin/index.php">Admin Panel</a></li>
            <?php endif; ?>
            <li><hr class="dropdown-divider border-secondary opacity-25"></li>
            <li><a class="dropdown-item py-2 px-3 rounded-2 text-danger" href="<?php echo BASE_URL; ?>user/logout.php">Logout</a></li>
          </ul>
        </div>
      <?php else: ?>
        <a href="<?php echo BASE_URL; ?>user/login.php">SIGN IN</a>
        <a href="<?php echo BASE_URL; ?>user/register.php" class="btn-premium btn-glow py-2 px-4" style="font-size: 0.8rem;">GET STARTED</a>
      <?php endif; ?>
      
      <a href="<?php echo BASE_URL; ?>cart/cart.php" class="cart-btn ms-2">
        <i class="bi bi-handbag-fill" style="font-size: 1.1rem; color: var(--text-main);"></i>
        <?php if ($cartCount > 0): ?>
          <span class="cart-badge"><?php echo $cartCount; ?></span>
        <?php endif; ?>
      </a>
    </div>

  </div>
</nav>


