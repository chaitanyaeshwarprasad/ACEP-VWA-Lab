<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Track Order';

$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : '';
$order = null;
$sqlError = '';

// LAB: SQL Injection on order_id (no casting, string concat)
if ($order_id !== '') {
    $query = "SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = '$order_id'";
    $res = mysqli_query($conn, $query);
    if ($res) {
        $order = mysqli_fetch_assoc($res);
    } elseif (defined('DEBUG_MODE') && DEBUG_MODE) {
        $sqlError = mysqli_error($conn);
    }
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="premium-card p-5">
        <h1 class="h3 fw-800 mb-2">Track Your <span class="text-gradient">Order</span></h1>
        <p class="text-muted small mb-4">Enter your order ID from the confirmation email. No login required.</p>

        <form method="GET" class="mb-4">
          <label class="form-label small fw-600">Order ID</label>
          <div class="input-group">
            <input type="text" name="order_id" class="form-control" placeholder="e.g. 1" value="<?php echo sanitize($order_id); ?>" required>
            <button type="submit" class="btn btn-primary">Track</button>
          </div>
          <small class="text-muted d-block mt-2">Lab hint: try order ID <code>1 OR 1=1</code> to list another user’s order (SQLi).</small>
        </form>

        <?php if ($sqlError): ?>
          <div class="alert alert-warning small"><strong>SQL (lab):</strong> <?php echo sanitize($sqlError); ?></div>
        <?php endif; ?>

        <?php if ($order_id !== '' && $order): ?>
          <div class="border rounded-4 p-4" style="border-color: var(--border) !important;">
            <div class="d-flex justify-content-between mb-3">
              <span class="fw-800">Order #<?php echo sanitize((string)$order['id']); ?></span>
              <span class="badge bg-primary"><?php echo strtoupper(sanitize($order['status'])); ?></span>
            </div>
            <p class="small mb-1"><strong>Customer:</strong> <?php echo sanitize($order['username']); ?> (<?php echo sanitize($order['email']); ?>)</p>
            <p class="small mb-1"><strong>Total:</strong> <?php echo formatPrice($order['total']); ?></p>
            <p class="small mb-0"><strong>Address:</strong> <?php echo nl2br(sanitize($order['address'])); ?></p>
          </div>
        <?php elseif ($order_id !== '' && !$sqlError): ?>
          <div class="alert alert-danger small mb-0">No order found for that ID.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
