<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Secure Checkout';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$uid = $_SESSION['user_id'];
$cart_res = mysqli_query($conn, "SELECT c.*, p.name FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $uid");

if (mysqli_num_rows($cart_res) === 0) redirect('cart.php');

$subtotal = 0;
while($row = mysqli_fetch_assoc($cart_res)) {
    $subtotal += $row['price'] * $row['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // Logic Flaw: Accept total from POST (Price tampering)
    $finalTotal = isset($_POST['total']) ? (float)$_POST['total'] : $subtotal;
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "INSERT INTO orders (user_id, total, address, phone) VALUES ($uid, $finalTotal, '$address', '$phone')");
    $order_id = mysqli_insert_id($conn);

    mysqli_data_seek($cart_res, 0);
    while($item = mysqli_fetch_assoc($cart_res)) {
        $pid = $item['product_id'];
        $qty = $item['quantity'];
        $prc = $item['price'];
        mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, $pid, $qty, $prc)");
    }

    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $uid");

    header("Location: ../order_success.php?id=$order_id");
    exit;
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5 mt-4">
  <div class="row g-5">
    
    <!-- Delivery Details -->
    <div class="col-lg-7">
      <h1 class="display-6 fw-800 mb-5 text-uppercase" style="letter-spacing: 2px;">CHECKOUT <span class="text-gradient">INFO</span></h1>
      
      <div class="premium-card p-5">
        <form method="POST">
          <input type="hidden" name="total" value="<?php echo $subtotal; ?>">
          
          <h5 class="fw-800 mb-4 h6 text-uppercase" style="letter-spacing: 2px;">1. SHIPPING DETAILS</h5>
          <div class="row g-4 mb-5">
            <div class="col-12">
              <label class="small text-muted fw-800 mb-2 text-uppercase" style="font-size: 0.65rem;">FULL NAME</label>
              <input type="text" class="form-control " name="name" value="<?php echo $_SESSION['username']; ?>" required>
            </div>
            <div class="col-12">
              <label class="small text-muted fw-800 mb-2 text-uppercase" style="font-size: 0.65rem;">DELIVERY ADDRESS</label>
              <textarea class="form-control " name="address" rows="3" placeholder="Enter complete address..." required></textarea>
            </div>
            <div class="col-md-6">
              <label class="small text-muted fw-800 mb-2 text-uppercase" style="font-size: 0.65rem;">PHONE NUMBER</label>
              <input type="tel" class="form-control " name="phone" placeholder="Your mobile number" required autocomplete="tel">
            </div>
            <div class="col-md-6">
              <label class="small text-muted fw-800 mb-2 text-uppercase" style="font-size: 0.65rem;">EMAIL ADDRESS</label>
              <input type="email" class="form-control opacity-50" value="<?php echo $_SESSION['email']; ?>" disabled>
            </div>
          </div>

          <h5 class="fw-800 mb-4 h6 text-uppercase" style="letter-spacing: 2px;">2. PAYMENT METHOD</h5>
          <div class="d-flex gap-3 mb-5">
            <div class="premium-card p-3 flex-grow-1 d-flex align-items-center gap-3 border-2" style="border-color: var(--primary); background: var(--accent);">
              <input class="form-check-input" type="radio" name="payment" id="payCod" value="cod" checked>
              <label class="form-check-label fw-800 small text-uppercase" for="payCod">CASH ON DELIVERY</label>
            </div>
            <div class="premium-card p-3 flex-grow-1 d-flex align-items-center gap-3 opacity-25" style="cursor: not-allowed;">
              <input class="form-check-input" type="radio" name="payment" disabled>
              <label class="form-check-label fw-800 small text-uppercase">CARD PAYMENT (N/A)</label>
            </div>
          </div>

          <button type="submit" name="place_order" class="btn-premium btn-glow w-100 py-3 text-uppercase fw-800" style="font-size: 1rem;">
            FINALIZE ORDER — <?php echo formatPrice($subtotal); ?>
          </button>
        </form>
      </div>
    </div>

    <!-- Review Summary -->
    <div class="col-lg-5">
      <div class="premium-card p-5" style="position: sticky; top: 110px;">
        <h5 class="fw-800 mb-4 h6 text-uppercase" style="letter-spacing: 2px;">ORDER ITEMS</h5>
        <div class="mb-4">
          <?php 
          mysqli_data_seek($cart_res, 0);
          while($row = mysqli_fetch_assoc($cart_res)): ?>
            <div class="d-flex justify-content-between mb-3 align-items-center">
              <div>
                <div class="fw-800 text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px; color: var(--text-main);"><?php echo sanitize($row['name']); ?></div>
                <div class="text-muted" style="font-size: 0.7rem;">QTY: <?php echo $row['quantity']; ?></div>
              </div>
              <span class="fw-800 small"><?php echo formatPrice($row['price'] * $row['quantity']); ?></span>
            </div>
          <?php endwhile; ?>
        </div>
        
        <hr class="border-secondary opacity-25 mb-4">
        
        <div class="d-flex justify-content-between align-items-end">
           <span class="fw-800 h6 text-uppercase mb-0">TOTAL</span>
           <span class="fw-800 h3 text-gradient mb-0 line-height-1"><?php echo formatPrice($subtotal); ?></span>
        </div>
        
        <div class="mt-5 p-3 rounded-4 glass border-0" style="background: rgba(255, 193, 7, 0.05); color: #ffc107;">
           <small class="small d-flex gap-2 fw-600" style="font-size: 0.7rem;">
             <i class="bi bi-shield-lock h5 mb-0"></i> YOUR DATA IS SECURED WITH END-TO-END ENCRYPTION TECHNOLOGIES.
           </small>
        </div>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


