<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Order Confirmed';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6 text-center">
      <div class="premium-card p-5 rounded-4 border-0 shadow-lg">
        <div class="mb-4 d-inline-block">
          <div class="float-ani" style="width:100px; height:100px; border-radius:50%; background:var(--success); display:flex; align-items:center; justify-content:center; color:white; font-size:3.5rem; box-shadow: 0 0 30px rgba(0,200,83,0.3);">
            <i class="bi bi-check2-all"></i>
          </div>
        </div>
        
        <h2 class="fw-800 mb-3">Order <span class="text-gradient">Placed!</span></h2>
        <p class="text-muted mb-4">
          Thank you for shopping with ACEP Shop. Your order <strong>#ORD-<?php echo str_pad($id, 5, '0', STR_PAD_LEFT); ?></strong> has been successfully placed and is being processed.
        </p>

        <div class="d-grid gap-2 mb-4">
          <a href="user/order_detail.php?id=<?php echo $id; ?>" class="btn btn-primary py-3 fw-700">TRACK ORDER</a>
          <a href="products/shop.php" class="btn btn-outline-light py-3">CONTINUE SHOPPING</a>
        </div>
        
        <p class="small text-muted mb-0">Confirmation email has been sent to your registered email address.</p>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>


