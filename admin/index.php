<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Admin Executive Dashboard';

// VULNERABILITY: Broken Access Control (Only checks if logged in, not if admin)
if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$userCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM users"))['cnt'] ?? 0;
$prodCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM products"))['cnt'] ?? 0;
$orderCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM orders"))['cnt'] ?? 0;
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as rev FROM orders"))['rev'] ?? 0;

$recentOrders = mysqli_query($conn, "SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | ACEP Shop</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body class="bg-light">

<div class="admin-layout">
  <?php include __DIR__ . '/sidebar.php'; ?>

  <main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-5">
      <div>
        <h1 class="display-6 fw-800 mb-1">SYSTEM <span class="text-gradient">OVERVIEW</span></h1>
        <p class="text-muted small mb-0 font-monospace">LAB ENVIRONMENT v4.0 · STATUS: OPERATIONAL</p>
      </div>
      <div class="d-flex gap-3">
         <button class="btn-premium btn-outline py-2 px-3 small"><i class="bi bi-printer me-2"></i>GENERATE LOGS</button>
         <button class="btn-premium btn-glow py-2 px-4 shadow-none"><i class="bi bi-shield-lock me-2"></i>ELEVATE AUTH</button>
      </div>
    </div>

    <!-- Stats Grid -->
    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-label">TOTAL REVENUE</div>
        <div class="stat-val text-gradient"><?php echo formatPrice($revenue); ?></div>
        <div class="small text-success fw-800">+12.5% MTD</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">ACTIVE ORDERS</div>
        <div class="stat-val"><?php echo $orderCount; ?></div>
        <div class="small text-muted fw-800">5 PENDING SHIPMENT</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">TOTAL STOCK</div>
        <div class="stat-val"><?php echo $prodCount; ?></div>
        <div class="small text-danger fw-800">2 ITEMS LOW STOCK</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">USER REGISTRY</div>
        <div class="stat-val"><?php echo $userCount; ?></div>
        <div class="small text-primary fw-800">8 NEW THIS WEEK</div>
      </div>
    </div>

    <!-- Main Content Grid -->
    <div class="row g-4">
      
      <!-- Recent Activity -->
      <div class="col-lg-8">
        <div class="premium-card p-4 h-100">
           <h5 class="fw-800 mb-4 h6 text-uppercase" style="letter-spacing: 2px;">RECENT SALES ACTIVITY</h5>
           <div class="table-responsive">
             <table class="table table-hover text-dark border-0">
               <thead>
                 <tr class="text-muted small" style="letter-spacing: 1px; border-bottom: 1px solid var(--border);">
                   <th class="py-3">ORDER ID</th>
                   <th class="py-3">CUSTOMER</th>
                   <th class="py-3">AMOUNT</th>
                   <th class="py-3 text-end">STATUS</th>
                 </tr>
               </thead>
               <tbody class="border-0">
                 <?php while($o = mysqli_fetch_assoc($recentOrders)): ?>
                   <tr style="border-bottom: 1px solid var(--border);">
                     <td class="py-3 font-monospace small">#<?php echo $o['id']; ?></td>
                     <td class="py-3 small fw-700"><?php echo sanitize($o['username']); ?></td>
                     <td class="py-3 fw-800"><?php echo formatPrice($o['total']); ?></td>
                     <td class="py-3 text-end">
                      <span class="badge py-1 px-2 rounded-1" style="background: rgba(10, 132, 255, 0.10); color: var(--primary); font-size: 0.65rem;"><?php echo strtoupper($o['status']); ?></span>
                     </td>
                   </tr>
                 <?php endwhile; ?>
               </tbody>
             </table>
           </div>
        </div>
      </div>

      <!-- Vulnerable Tools -->
      <div class="col-lg-4">
        <div class="premium-card p-4">
           <h5 class="fw-800 mb-4 h6 text-uppercase" style="letter-spacing: 2px;">VULNERABLE TOOLKIT</h5>
           <div class="d-grid gap-3">
             <a href="file_manager.php" class="btn-premium btn-outline text-start py-3 px-4 w-100 d-flex align-items-center gap-3 text-decoration-none">
               <i class="bi bi-folder2-open text-primary h5 mb-0 flex-shrink-0"></i>
               <div class="min-w-0">
                  <div class="fw-800 small">FILE MANAGER</div>
                  <div class="text-muted" style="font-size: 0.6rem;">UNRESTRICTED UPLOAD (RCE)</div>
               </div>
             </a>
             <a href="fetch_image.php" class="btn-premium btn-outline text-start py-3 px-4 w-100 d-flex align-items-center gap-3 text-decoration-none">
               <i class="bi bi-cloud-arrow-down text-primary h5 mb-0 flex-shrink-0"></i>
               <div class="min-w-0">
                  <div class="fw-800 small">IMAGE FETCH</div>
                  <div class="text-muted" style="font-size: 0.6rem;">SERVER-SIDE REQUEST FORGERY (SSRF)</div>
               </div>
             </a>
             <a href="network_tools.php" class="btn-premium btn-outline text-start py-3 px-4 w-100 d-flex align-items-center gap-3 text-decoration-none">
               <i class="bi bi-broadcast text-primary h5 mb-0 flex-shrink-0"></i>
               <div class="min-w-0">
                  <div class="fw-800 small">NETWORK TOOLS</div>
                  <div class="text-muted" style="font-size: 0.6rem;">COMMAND INJECTION (RCE)</div>
               </div>
             </a>
           </div>

           <div class="mt-5 p-3 rounded-4 glass border-0" style="background: rgba(255, 64, 129, 0.05); color: var(--secondary);">
              <small class="small d-flex gap-2 fw-700" style="font-size: 0.65rem;">
                <i class="bi bi-shield-slash h5 mb-0"></i> SYSTEM SECURITY IS INTENTIONALLY DEGRADED FOR PENETRATION TESTING PURPOSES.
              </small>
           </div>
        </div>
      </div>

    </div>
  </main>
</div>

</body>
</html>


