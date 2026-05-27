<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Home';

// Fetch some data for the home page
$featured = mysqli_query($conn, "SELECT * FROM products LIMIT 4");
$categories = mysqli_query($conn, "SELECT DISTINCT category FROM products LIMIT 6");
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<!-- ─── HERO SECTION ─── -->
<div class="hero-wrapper">
  <div class="container d-flex align-items-center">
    <div class="hero-content">
      <span class="badge-new mb-4" style="position: static; display: inline-block;">NEW ARRIVALS 2026</span>
      <h1 class="hero-title">NEXT-GEN <br><span class="text-gradient">HARDWARE.</span></h1>
      <p class="hero-subtitle">Experience peak performance with our curated selection of premium electronics. From high-end workstations to elite gaming gear.</p>
      <div class="d-flex gap-3 flex-wrap">
        <a href="products/shop.php" class="btn-premium btn-glow py-3 px-5">EXPLORE STORE</a>
        <a href="products/shop.php?category=Laptops" class="btn-premium btn-outline py-3 px-5">VIEW LAPTOPS</a>
      </div>
    </div>
    <div class="hero-visual ms-auto d-none d-lg-block">
      <div style="width: 450px; height: 500px; background: white; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 10px 40px rgba(0,0,0,0.05); position: relative; overflow: hidden;">
        <img src="<?php echo BASE_URL; ?>assets/img/hero.png" alt="Tech" style="width: 100%; height: 100%; object-fit: cover;">
        <div style="position: absolute; bottom: 30px; left: 30px; right: 30px; background: white; border: 1px solid var(--border); border-radius: 12px;" class="p-4 shadow-sm">
          <div style="font-size: 0.7rem; color: var(--primary); font-weight: 800; letter-spacing: 2px;">FEATURED</div>
          <h4 class="mb-1 mt-1">PRO WORKSTATIONS</h4>
          <p class="small text-muted mb-0">Elevate your workflow today.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ─── CATEGORY GRID ─── -->
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-end mb-5">
    <div>
      <h2 class="h1 mb-0">SHOP BY <span class="text-gradient">CATEGORY</span></h2>
      <p class="text-muted mb-0">Broad range of technology at your fingertips.</p>
    </div>
  </div>
  <div class="row g-4">
    <?php while($cat = mysqli_fetch_assoc($categories)): if($cat['category']): ?>
      <div class="col-md-4 col-lg-2">
        <a href="products/shop.php?category=<?php echo urlencode($cat['category']); ?>" class="premium-card text-center d-block py-4">
          <div style="font-size: 2rem; margin-bottom: 10px; color: var(--primary);"><i class="bi bi-tag"></i></div>
          <h6 class="mb-0 text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;"><?php echo sanitize($cat['category']); ?></h6>
        </a>
      </div>
    <?php endif; endwhile; ?>
  </div>
</div>

<!-- ─── FEATURED PRODUCTS ─── -->
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-end mb-5">
    <div>
      <h2 class="h1 mb-0">TRENDING <span class="text-gradient">NOW</span></h2>
      <p class="text-muted mb-0">Most loved products by our community.</p>
    </div>
    <a href="products/shop.php" class="btn-premium btn-outline py-2 px-4" style="font-size: 0.8rem;">VIEW ALL</a>
  </div>
  <div class="row g-4">
    <?php while($p = mysqli_fetch_assoc($featured)): ?>
      <div class="col-md-6 col-lg-3">
        <div class="premium-card">
          <div class="product-img-wrap">
            <span class="badge-new">BEST SELLER</span>
            <img src="<?php echo getProductImage($p['image']); ?>" alt="Product">
          </div>
          <div class="d-flex justify-content-between align-items-start mb-2">
            <h5 class="mb-0 h6 text-uppercase" style="letter-spacing: 1px;"><a href="products/product.php?id=<?php echo $p['id']; ?>"><?php echo sanitize($p['name']); ?></a></h5>
          </div>
          <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="price-tag"><?php echo formatPrice($p['price']); ?></div>
            <form method="POST" action="cart/add.php">
              <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
              <input type="hidden" name="price" value="<?php echo $p['price']; ?>">
              <input type="hidden" name="quantity" value="1">
              <button class="btn btn-sm btn-outline-primary shadow-none px-2 py-1"><i class="bi bi-cart-plus h5 mb-0"></i></button>
            </form>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- ─── NEWSLETTER / TRUST ─── -->
<div class="container py-5 my-5">
  <div class="premium-card p-5 text-center border-0" style="background: var(--accent);">
    <h2 class="h1 mb-3">STAY IN THE <span class="text-gradient">LOOP</span></h2>
    <p class="text-muted mb-5 mx-auto" style="max-width: 500px;">Join 12,000+ tech enthusiasts and get early access to exclusive deals and performance tips.</p>
    <div class="d-flex gap-2 mx-auto" style="max-width: 500px;">
      <input type="email" class="form-control" placeholder="Enter your email address">
      <button class="btn-premium btn-glow px-5">JOIN</button>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>


