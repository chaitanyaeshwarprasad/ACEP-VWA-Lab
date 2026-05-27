<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$id = isset($_GET['id']) ? $_GET['id'] : '0';
$query = "SELECT * FROM products WHERE id = $id";
$res = mysqli_query($conn, $query);
$product = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : null;

$pageTitle = $product ? $product['name'] : 'Product Not Found';
$productId = $product ? (int)$product['id'] : 0;

// Handle review submission (Stored XSS)
if ($product && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $user_name = isLoggedIn() ? $_SESSION['username'] : (isset($_POST['user_name']) ? $_POST['user_name'] : 'Guest');
    $review_text = $_POST['review_text']; // NO SANITIZATION
    $rating = (int)$_POST['rating'];

    mysqli_query($conn, "INSERT INTO reviews (product_id, user_name, review, rating) VALUES ($productId, '$user_name', '$review_text', $rating)");
    header('Location: product.php?id=' . urlencode((string)$id) . '&reviewed=1');
    exit;
}

$reviews = [];
$reviews_res = mysqli_query($conn, "SELECT * FROM reviews WHERE product_id = $productId ORDER BY created_at DESC LIMIT 50");
if ($reviews_res) {
    while ($row = mysqli_fetch_assoc($reviews_res)) {
        $reviews[] = $row;
    }
}
$reviewCount = count($reviews);
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5 mt-4 product-page">
  <?php if ($product): ?>
  <div class="details-layout">
    
    <!-- Left: Gallery -->
    <div>
      <div class="gallery-main">
        <img src="<?php echo getProductImage($product['image']); ?>" alt="Product" class="img-fluid" id="mainImage" loading="eager" decoding="async">
      </div>
    </div>

    <!-- Right: Info -->
    <div>
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0" style="font-size: 0.75rem; letter-spacing: 1px;">
          <li class="breadcrumb-item"><a href="shop.php" class="text-muted">STORE</a></li>
          <li class="breadcrumb-item"><a href="shop.php?category=<?php echo urlencode($product['category']); ?>" class="text-muted"><?php echo strtoupper($product['category']); ?></a></li>
          <li class="breadcrumb-item active text-primary" aria-current="page"><?php echo strtoupper($product['name']); ?></li>
        </ol>
      </nav>

      <h1 class="display-5 fw-800 mb-3"><?php echo sanitize($product['name']); ?></h1>
      
      <div class="d-flex align-items-center gap-3 mb-4">
        <div style="color: #ffc107; font-size: 0.9rem;">
          <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
        </div>
        <span class="text-muted small fw-600"><?php echo $reviewCount; ?> VERIFIED REVIEWS</span>
      </div>

      <div class="price-tag mb-4" style="font-size: 2.5rem;"><?php echo formatPrice($product['price']); ?></div>
      
      <p class="text-muted mb-4" style="font-size: 1.05rem; line-height: 1.8;">
        <?php echo sanitize($product['description']); ?>
      </p>

      <p class="mb-5">
        <a href="<?php echo BASE_URL; ?>view_manual.php?file=product-<?php echo (int)$product['id']; ?>.txt" class="text-primary small fw-600 text-decoration-none">
          <i class="bi bi-file-earmark-text me-1"></i>View product manual
        </a>
      </p>

      <div class="premium-card p-4 rounded-4 mb-5 border-0" style="">
        <form method="POST" action="<?php echo BASE_URL; ?>cart/add.php">
          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
          <!-- Business Logic: Price tampering allowed -->
          <input type="hidden" name="price" value="<?php echo $product['price']; ?>">
          
          <div class="d-flex gap-3">
            <div style="width: 120px;">
              <input type="number" name="quantity" class="form-control text-center py-3" value="1" min="1">
            </div>
            <button type="submit" class="btn-premium btn-glow flex-grow-1 py-3 text-uppercase">
              <i class="bi bi-cart-plus me-2"></i>ADD TO CART
            </button>
          </div>
        </form>
      </div>

      <div class="row g-4 text-center">
        <div class="col-6 col-md-4">
           <div class="premium-card py-3 rounded-3"><i class="bi bi-truck text-primary h4 d-block"></i><span class="small text-muted">FREE DELIVERY</span></div>
        </div>
        <div class="col-6 col-md-4">
           <div class="premium-card py-3 rounded-3"><i class="bi bi-shield-check text-primary h4 d-block"></i><span class="small text-muted">2-YEAR WARRANTY</span></div>
        </div>
        <div class="col-12 col-md-4">
           <div class="premium-card py-3 rounded-3"><i class="bi bi-arrow-repeat text-primary h4 d-block"></i><span class="small text-muted">30-DAY RETURNS</span></div>
        </div>
      </div>

    </div>
  </div>

  <!-- Reviews Section -->
  <div class="row mt-5 pt-5">
    <div class="col-lg-8 mx-auto">
      <h3 class="fw-800 mb-5">VOICES OF THE <span class="text-gradient">COMMUNITY</span></h3>
      
      <?php if(isset($_GET['reviewed'])): ?>
        <div class="premium-card p-3 rounded-3 mb-4 border-0" style="background: rgba(0, 200, 83, 0.1); color: #00c853;">Your review has been successfully posted!</div>
      <?php endif; ?>

      <div class="mb-5">
        <?php if ($reviewCount > 0): ?>
          <?php foreach ($reviews as $rev): ?>
            <div class="premium-card mb-4 p-4 border-0" style="background: var(--surface);">
              <div class="d-flex justify-content-between mb-3">
                <div class="d-flex align-items-center gap-3">
                  <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--border); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem;">
                    <?php echo strtoupper(substr($rev['user_name'], 0, 1)); ?>
                  </div>
                  <div>
                    <div class="fw-800 small text-uppercase"><?php echo sanitize($rev['user_name']); ?></div>
                    <div class="text-muted" style="font-size: 0.7rem;">VERIFIED BUYER</div>
                  </div>
                </div>
                <div style="color: #ffc107; font-size: 0.75rem;">
                   <?php for($i=0;$i<$rev['rating'];$i++) echo '<i class="bi bi-star-fill"></i>'; ?>
                </div>
              </div>
              <!-- VULNERABILITY: Stored XSS -->
              <p class="text-muted small mb-0"><?php echo $rev['review']; ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted p-5 text-center glass rounded-4 border-0">Be the first to share your experience with this hardware.</p>
        <?php endif; ?>
      </div>

      <div class="premium-card p-5 mb-5">
        <h5 class="fw-800 mb-4">LEAVE A REVIEW</h5>
        <form method="POST">
          <?php if(!isLoggedIn()): ?>
            <div class="form-group mb-4">
              <label>Your Name</label>
              <input type="text" name="user_name" class="form-control " placeholder="Public alias" required>
            </div>
          <?php endif; ?>
          <div class="form-group mb-4">
            <label>Rating</label>
            <select name="rating" class="form-control ">
              <option value="5">⭐⭐⭐⭐⭐ Excellent (5/5)</option>
              <option value="4">⭐⭐⭐⭐ Good (4/5)</option>
              <option value="3">⭐⭐⭐ Average (3/5)</option>
              <option value="2">⭐⭐ Fair (2/5)</option>
              <option value="1">⭐ Poor (1/5)</option>
            </select>
          </div>
          <div class="form-group mb-4">
            <label>Your Experience</label>
            <textarea name="review_text" class="form-control " rows="5" placeholder="Specs performance, build quality, and thoughts..." required></textarea>
          </div>
          <button type="submit" name="submit_review" class="btn-premium btn-glow px-5">POST REVIEW</button>
        </form>
      </div>
    </div>
  </div>

  <?php else: ?>
  <div class="text-center py-5">
    <h1 class="display-6 fw-800 mb-3">Product not found</h1>
    <p class="text-muted mb-4">This item is unavailable or the link may be incorrect.</p>
    <a href="shop.php" class="btn btn-primary">Back to store</a>
  </div>
  <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


