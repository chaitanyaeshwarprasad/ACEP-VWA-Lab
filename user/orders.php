<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Order History';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$user = getCurrentUser();
$uid = $user['id'];

$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $uid ORDER BY created_at DESC");
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5">
  <div class="row g-4">
    
    <!-- Sidebar -->
    <div class="col-lg-3">
      <div class="card glass p-4 text-center border-0 rounded-4">
        <div class="mb-3">
          <div style="width:100px; height:100px; border-radius:50%; background:var(--gradient); display:flex; align-items:center; justify-content:center; font-size:3rem; font-family:'Syne'; font-weight:800; color:white; margin: 0 auto;">
            <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
          </div>
        </div>
        <h4 class="fw-800 h5 mb-1"><?php echo sanitize($user['username']); ?></h4>
        <div class="badge bg-primary px-3 rounded-pill"><?php echo strtoupper($user['role']); ?></div>
      </div>

      <div class="list-group glass border-0 rounded-4 overflow-hidden mt-4">
        <a href="profile.php" class="list-group-item list-group-item-action py-3 px-4"><i class="bi bi-person-circle me-3"></i>Profile Settings</a>
        <a href="orders.php" class="list-group-item list-group-item-action active py-3 px-4"><i class="bi bi-bag-check me-3"></i>Order History</a>
        <a href="logout.php" class="list-group-item list-group-item-action py-3 px-4 text-danger"><i class="bi bi-box-arrow-right me-3"></i>Logout</a>
      </div>
    </div>

    <!-- Content -->
    <div class="col-lg-9">
      <h2 class="fw-800 mb-4 h3">My <span class="text-gradient">Orders</span></h2>

      <?php if(mysqli_num_rows($orders) > 0): ?>
      <div class="card glass border-0 rounded-4 overflow-hidden shadow-sm">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php while($o = mysqli_fetch_assoc($orders)): ?>
              <tr>
                <td><span class="fw-700">#ORD-<?php echo str_pad($o['id'], 5, '0', STR_PAD_LEFT); ?></span></td>
                <td><span class="text-muted small"><?php echo date('d M Y', strtotime($o['created_at'])); ?></span></td>
                <td class="fw-700"><?php echo formatPrice($o['total']); ?></td>
                <td>
                  <?php 
                  $color = match($o['status']) {
                    'pending' => 'warning',
                    'shipped' => 'info',
                    'delivered' => 'success',
                    default => 'danger'
                  };
                  ?>
                  <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> px-2 py-1"><?php echo strtoupper($o['status']); ?></span>
                </td>
                <td>
                  <a href="order_detail.php?id=<?php echo $o['id']; ?>" class="btn btn-sm btn-outline-primary shadow-none">View Details</a>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php else: ?>
      <div class="card glass p-5 text-center border-0 rounded-4">
        <i class="bi bi-bag-x" style="font-size:3rem; color:var(--text-muted)"></i>
        <h5 class="mt-3">No orders found</h5>
        <p class="text-muted small">You haven't placed any orders yet. Start shopping to see them here.</p>
        <a href="../products/shop.php" class="btn btn-primary mt-2 px-4 shadow-none">Visit Shop</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


