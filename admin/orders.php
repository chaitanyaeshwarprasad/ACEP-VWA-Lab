<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Order Management';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$msg = '';
// Update Status
if (isset($_POST['update_status'])) {
    $oid = (int)$_POST['order_id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE id = $oid");
    $msg = "Order #$oid updated to $status.";
}

$orders = mysqli_query($conn, "SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Management | Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
<div class="admin-layout">
  <?php include __DIR__ . '/sidebar.php'; ?>

  <main class="admin-main">
    <div class="d-flex justify-content-between align-items-center mb-5">
      <div>
        <h1 class="fw-800 h3 mb-1">Sales <span class="text-gradient">Orders</span></h1>
        <p class="text-muted small mb-0">Review and process customer orders.</p>
      </div>
    </div>

    <?php if($msg): ?><div class="alert alert-success small mb-4 py-2"><?php echo $msg; ?></div><?php endif; ?>

    <div class="card glass border-0 rounded-4 overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th>Order #</th>
              <th>Customer</th>
              <th>Total Amount</th>
              <th>Date Placed</th>
              <th>Current Status</th>
              <th class="text-end">Update</th>
            </tr>
          </thead>
          <tbody>
            <?php while($o = mysqli_fetch_assoc($orders)): ?>
            <tr>
              <td><span class="fw-700 text-primary small">#ORD-<?php echo str_pad($o['id'], 5, '0', STR_PAD_LEFT); ?></span></td>
              <td><span class="fw-600 small"><?php echo sanitize($o['username']); ?></span></td>
              <td class="fw-700"><?php echo formatPrice($o['total']); ?></td>
              <td class="small text-muted"><?php echo date('d M Y, H:i', strtotime($o['created_at'])); ?></td>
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
              <td class="text-end">
                <form method="POST" class="d-flex gap-2 justify-content-end align-items-center">
                  <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                  <select name="status" class="form-select form-select-sm" style="width:120px; font-size:11px;">
                    <option value="pending" <?php if($o['status']==='pending') echo 'selected';?>>Pending</option>
                    <option value="shipped" <?php if($o['status']==='shipped') echo 'selected';?>>Shipped</option>
                    <option value="delivered" <?php if($o['status']==='delivered') echo 'selected';?>>Delivered</option>
                    <option value="cancelled" <?php if($o['status']==='cancelled') echo 'selected';?>>Cancelled</option>
                  </select>
                  <button type="submit" name="update_status" class="btn btn-sm btn-primary py-1 px-2"><i class="bi bi-save"></i></button>
                </form>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>




