<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Order Details';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

// VULNERABILITY: IDOR (Insecure Direct Object Reference)
// No check to see if the order belongs to the current user
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$order_res = mysqli_query($conn, "SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = $id");
$order = mysqli_fetch_assoc($order_res);

if (!$order) {
    header("Location: orders.php");
    exit;
}

$items = mysqli_query($conn, "SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $id");
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-800 h3 mb-0">Order <span class="text-gradient">#<?php echo str_pad($id, 5, '0', STR_PAD_LEFT); ?></span></h2>
    <a href="orders.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-2"></i>Back to Orders</a>
  </div>

  <div class="row g-4">
    <!-- Items -->
    <div class="col-lg-8">
      <div class="card glass border-0 rounded-4 overflow-hidden mb-4 shadow-sm">
        <div class="p-4 border-bottom border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
           <h5 class="fw-700 mb-0">Items in Order</h5>
           <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2"><?php echo strtoupper($order['status']); ?></span>
        </div>
        <div class="table-responsive">
          <table class="table mb-0">
            <thead class="small text-muted">
              <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th class="text-end">Total</th>
              </tr>
            </thead>
            <tbody>
              <?php while($item = mysqli_fetch_assoc($items)): ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <img src="<?php echo htmlspecialchars(getProductImage($item['image']), ENT_QUOTES, 'UTF-8'); ?>" class="rounded-2" width="48" height="48" style="object-fit:cover;" alt="">
                    <div class="fw-600 small"><?php echo sanitize($item['name']); ?></div>
                  </div>
                </td>
                <td class="small"><?php echo formatPrice($item['price']); ?></td>
                <td class="small"><?php echo $item['quantity']; ?></td>
                <td class="fw-700 text-end"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
            <tfoot class="border-top border-secondary border-opacity-10">
              <tr>
                <td colspan="3" class="text-end text-muted fw-600">Grand Total</td>
                <td class="text-end fw-800 h5 text-gradient"><?php echo formatPrice($order['total']); ?></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

    <!-- Info Column -->
    <div class="col-lg-4">
      <div class="card glass border-0 rounded-4 p-4 mb-4 shadow-sm h-100">
        <h5 class="fw-700 mb-4">Order Info</h5>
        
        <div class="mb-4">
          <label class="small text-muted fw-600 d-block mb-1">Customer</label>
          <div class="fw-600"><?php echo sanitize($order['username']); ?></div>
          <div class="small text-muted"><?php echo sanitize($order['email']); ?></div>
        </div>

        <div class="mb-4">
          <label class="small text-muted fw-600 d-block mb-1">Delivery Address</label>
          <div class="small text-muted" style="line-height:1.5;"><?php echo nl2br(sanitize($order['address'])); ?></div>
        </div>

        <div class="mb-4">
          <label class="small text-muted fw-600 d-block mb-1">Contact Phone</label>
          <div class="small text-muted"><?php echo !empty($order['phone']) ? sanitize($order['phone']) : '—'; ?></div>
        </div>

        <div class="mt-auto">
          <button class="btn btn-outline-primary w-100 mb-2 py-2 small" onclick="window.print()"><i class="bi bi-printer me-2"></i>Print Invoice</button>
          <button class="btn btn-outline-secondary w-100 py-2 small"><i class="bi bi-chat-dots me-2"></i>Contact Support</button>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


