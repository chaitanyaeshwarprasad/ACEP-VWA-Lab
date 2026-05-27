<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Shopping Cart';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php?redirect=cart/cart.php');

$uid = $_SESSION['user_id'];
$msg = '';

// Update quantity (Logic Flaw: Negatives allowed)
if (isset($_POST['update_qty'])) {
    $cid = (int)$_POST['cart_id'];
    $qty = (int)$_POST['quantity'];
    mysqli_query($conn, "UPDATE cart SET quantity = $qty WHERE id = $cid AND user_id = $uid");
    $msg = "CARGO UPDATED SUCCESSFULLY";
}

// Remove item
if (isset($_GET['remove'])) {
    $cid = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE id = $cid AND user_id = $uid");
    $msg = "ITEM REMOVED FROM CART";
}

$cart_res = mysqli_query($conn, "SELECT c.*, p.name, p.image, p.price as current_price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $uid");
$total = 0;
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5 mt-4">
  <h1 class="display-6 fw-800 mb-5 text-uppercase" style="letter-spacing: 2px;">Your <span class="text-gradient">Cart</span></h1>

  <?php if($msg): ?>
    <div class="premium-card p-3 rounded-3 mb-4 border-0" style="background: rgba(10, 132, 255, 0.10); color: var(--primary); font-size: 0.8rem; font-weight: 700;">
      <i class="bi bi-info-circle me-2"></i><?php echo $msg; ?>
    </div>
  <?php endif; ?>

  <div class="row g-5">
    
    <!-- Cart Items -->
    <div class="col-lg-8">
      <?php if(mysqli_num_rows($cart_res) > 0): ?>
        <div class="premium-card p-0 overflow-hidden">
          <div class="table-responsive">
            <table class="table mb-0 text-dark border-0">
              <thead>
                <tr class="text-muted" style="font-size: 0.75rem; letter-spacing: 1px; border-bottom: 1px solid var(--border);">
                  <th class="ps-4 py-4">PRODUCT</th>
                  <th class="py-4">PRICE</th>
                  <th class="py-4">QUANTITY</th>
                  <th class="py-4">SUBTOTAL</th>
                  <th class="py-4 pe-4"></th>
                </tr>
              </thead>
              <tbody class="border-0">
                <?php while($c = mysqli_fetch_assoc($cart_res)): 
                  $displayPrice = $c['price'];
                  $sub = (float)$displayPrice * (int)$c['quantity'];
                  $total += $sub;
                ?>
                  <tr style="border-bottom: 1px solid var(--border);">
                    <td class="ps-4 py-4">
                      <div class="d-flex align-items-center gap-3">
                        <div style="width: 70px; height: 70px; border-radius: 12px; overflow: hidden; background: var(--surface); border: 1px solid var(--border);">
                          <img src="<?php echo getProductImage($c['image']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="fw-800 text-uppercase" style="font-size: 0.85rem; max-width: 250px;"><?php echo sanitize($c['name']); ?></div>
                      </div>
                    </td>
                    <td class="py-4 fw-600"><?php echo formatPrice($displayPrice); ?></td>
                    <td class="py-4">
                      <form method="POST" class="d-flex align-items-center gap-2">
                        <input type="hidden" name="cart_id" value="<?php echo $c['id']; ?>">
                        <input type="number" name="quantity" value="<?php echo $c['quantity']; ?>" class="form-control py-1 px-2 text-center" style="width: 60px; font-size: 0.8rem;">
                        <button type="submit" name="update_qty" class="btn btn-sm btn-outline-primary py-1 px-2 border-0 glass"><i class="bi bi-arrow-repeat"></i></button>
                      </form>
                    </td>
                    <td class="py-4 fw-800 text-gradient"><?php echo formatPrice($sub); ?></td>
                    <td class="py-4 pe-4 text-end">
                      <a href="?remove=<?php echo $c['id']; ?>" class="text-muted hover-danger"><i class="bi bi-x-circle h5 mb-0"></i></a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php else: ?>
        <div class="premium-card p-5 text-center border-0 rounded-4">
          <i class="bi bi-cart-x" style="font-size:4rem; color:var(--primary)"></i>
          <h4 class="mt-4 fw-800">YOUR CART IS EMPTY</h4>
          <p class="text-muted">YOU HAVEN'T ADDED ANY HARDWARE TO YOUR CART YET.</p>
          <a href="../products/shop.php" class="btn-premium btn-glow mt-4 px-5">DISCOVER PRODUCTS</a>
        </div>
      <?php endif; ?>
    </div>

    <!-- Summary Column -->
    <div class="col-lg-4">
      <div class="premium-card p-4">
         <h5 class="fw-800 mb-4 h6 text-uppercase" style="letter-spacing: 2px;">ORDER SUMMARY</h5>
         
         <div class="d-flex justify-content-between mb-3">
           <span class="text-muted small fw-600">ITEMS TOTAL</span>
           <span class="fw-800 small"><?php echo formatPrice($total); ?></span>
         </div>
         <div class="d-flex justify-content-between mb-3">
           <span class="text-muted small fw-600">SHIPPING & HANDLING</span>
           <span class="text-success small fw-800">FREE</span>
         </div>
         <div class="d-flex justify-content-between mb-4">
           <span class="text-muted small fw-600">SALES TAX</span>
           <span class="fw-800 small">₹00.00</span>
         </div>

         <hr class="border-secondary opacity-25 mb-4">

         <div class="d-flex justify-content-between align-items-end mb-5">
           <span class="fw-800 h6 text-uppercase mb-0">TOTAL ESTIMATE</span>
           <span class="fw-800 h3 text-gradient mb-0 line-height-1"><?php echo formatPrice($total); ?></span>
         </div>

         <form action="checkout.php" method="POST">
           <input type="hidden" name="total" value="<?php echo $total; ?>">
           <button type="submit" class="btn-premium btn-glow w-100 py-3 text-uppercase" <?php if($total<=0 && mysqli_num_rows($cart_res) == 0) echo 'disabled'; ?>>
             PROCEED TO CHECKOUT <i class="bi bi-arrow-right ms-2"></i>
           </button>
         </form>

         <div class="text-center mt-4">
           <img src="https://img.shields.io/badge/SECURE-PAYMENT-0a84ff?style=flat&logo=lock" class="opacity-50">
         </div>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


