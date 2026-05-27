<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Shop';

// Vulnerabilities: Reflected XSS, SQL Injection
$search   = isset($_GET['q']) ? $_GET['q'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';
$sort     = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page     = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage  = 9;
$offset   = ($page - 1) * $perPage;

$where = "WHERE 1=1";
// Single injection point so classic payloads like ' OR '1'='1' -- work (search was duplicated before).
if ($search) $where .= " AND CONCAT(p.name, ' ', p.description) LIKE '%$search%'";
if ($category) $where .= " AND p.category = '$category'";
// Lab: extra WHERE clause (time-based blind SQLi — nested SELECT prevents MariaDB optimizer skip).
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
if ($filter !== '') $where .= " AND ($filter)";

$orderByMap = [
    'price_asc'  => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'name'       => 'p.name ASC',
    'newest'     => 'p.id DESC',
];
// Lab: unknown sort values pass through to ORDER BY (time-based blind SQLi).
$orderBy = $orderByMap[$sort] ?? $sort;

$productQuery = "SELECT * FROM products p $where ORDER BY $orderBy LIMIT $perPage OFFSET $offset";
$products = mysqli_query($conn, $productQuery);

$totalItems = 0;
$totalPages = 1;
if ($products) {
    $countResult = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products p $where"));
    $totalItems = (int)($countResult['total'] ?? 0);
    $totalPages = max(1, (int)ceil($totalItems / $perPage));
}
$sqliLabError = '';
if (!$products && defined('DEBUG_MODE') && DEBUG_MODE) {
    $sqliLabError = mysqli_error($conn);
}
$catResult = mysqli_query($conn, "SELECT DISTINCT category, COUNT(*) as cnt FROM products GROUP BY category");
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5">
  <div class="shop-grid">
    
    <!-- Sidebar Filters -->
    <aside class="sidebar-sticky">
      <div class="premium-card p-4">
        <h5 class="fw-800 mb-4 h6 text-uppercase" style="letter-spacing: 2px;">Filters</h5>
        
        <form method="GET" action="shop.php" id="filterForm">
          <div class="filter-group">
            <h6 class="filter-title">Keyword</h6>
            <div class="search-inner">
               <i class="bi bi-search" style="left: 12px; font-size: 0.8rem;"></i>
               <input type="text" name="q" class="form-control py-2 ps-5" placeholder="Search..." value="<?php echo sanitize($search); ?>" style="font-size: 0.8rem;">
            </div>
          </div>

          <div class="filter-group">
            <h6 class="filter-title">Categories</h6>
            <div class="form-check mb-2">
              <input class="form-check-input" type="radio" name="category" value="" id="catAll" <?php if(!$category) echo 'checked'; ?> onchange="this.form.submit()">
              <label class="form-check-label small text-muted" for="catAll">All Categories</label>
            </div>
            <?php while($cat = mysqli_fetch_assoc($catResult)): if($cat['category']): ?>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="category" value="<?php echo $cat['category']; ?>" id="cat_<?php echo $cat['category']; ?>" <?php if($category===$cat['category']) echo 'checked'; ?> onchange="this.form.submit()">
                <label class="form-check-label small text-muted" for="cat_<?php echo $cat['category']; ?>">
                  <?php echo sanitize($cat['category']); ?> (<?php echo $cat['cnt']; ?>)
                </label>
              </div>
            <?php endif; endwhile; ?>
          </div>

          <div class="filter-group">
            <h6 class="filter-title">Sort By</h6>
            <select name="sort" class="form-control py-2" style="font-size: 0.8rem;" onchange="this.form.submit()">
              <option value="newest" <?php if($sort==='newest') echo 'selected';?>>Newest Arrivals</option>
              <option value="price_asc" <?php if($sort==='price_asc') echo 'selected';?>>Price: Low to High</option>
              <option value="price_desc" <?php if($sort==='price_desc') echo 'selected';?>>Price: High to Low</option>
              <option value="name" <?php if($sort==='name') echo 'selected';?>>Name: A-Z</option>
            </select>
          </div>

          <button type="submit" class="btn-premium btn-glow w-100 py-2 mt-3" style="font-size: 0.8rem;">REFINE RESULTS</button>
          <a href="shop.php" class="btn btn-link btn-sm w-100 mt-2 text-decoration-none text-muted" style="font-size: 0.7rem;">RESET ALL</a>
        </form>
      </div>
    </aside>

    <!-- Main Content -->
    <main>
      <?php if ($sqliLabError): ?>
        <div class="alert alert-warning small mb-3" role="alert">
          <strong>SQL (lab):</strong> <?php echo sanitize($sqliLabError); ?>
          <span class="d-block mt-1 text-muted">UNION: <code>1,2,3,4,5,6,7,8</code> then <code>VERSION()</code> in column 2. Blind: <code>filter=(SELECT 1 FROM (SELECT SLEEP(5))x)</code>.</span>
        </div>
      <?php endif; ?>

      <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
          <h1 class="h3 mb-1">
            <?php if($search): ?> SEARCH RESULTS FOR "<span class="text-gradient"><?php echo $search; // Reflected XSS — your payload may appear here AND in product cards if UNION succeeds ?></span>" <?php else: ?> EXPLORE <span class="text-gradient">STORE</span> <?php endif; ?>
          </h1>
          <p class="text-muted small mb-0">PROPER ALIGNMENT & PREMIUM DISPLAY ENABLED</p>
        </div>
        <div class="small text-muted d-none d-md-block"><?php echo $totalItems; ?> products found</div>
      </div>

      <?php if($products && mysqli_num_rows($products) > 0): ?>
        <div class="row g-4">
          <?php while($p = mysqli_fetch_assoc($products)): ?>
            <div class="col-md-6 col-lg-4">
              <div class="premium-card">
                <div class="product-img-wrap">
                  <span class="badge-new">NEW</span>
                  <img src="<?php echo getProductImage($p['image']); ?>" alt="<?php echo sanitize($p['name']); ?>">
                </div>
                <h6 class="mb-1 text-uppercase" style="letter-spacing: 1px;"><a href="product.php?id=<?php echo $p['id']; ?>"><?php echo sanitize($p['name']); ?></a></h6>
                <div class="small text-muted mb-3"><?php echo sanitize($p['category']); ?></div>
                <div class="d-flex justify-content-between align-items-center">
                  <div class="price-tag"><?php echo formatPrice($p['price']); ?></div>
                  <form method="POST" action="<?php echo BASE_URL; ?>cart/add.php">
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

        <!-- Pagination -->
        <?php if($totalPages > 1): ?>
          <nav class="mt-5">
            <ul class="pagination pagination-premium justify-content-center">
              <?php for($i=1; $i<=$totalPages; $i++): ?>
                <li class="page-item <?php if($i===$page) echo 'active'; ?>">
                  <a class="page-link py-2 px-3 mx-1 rounded-3 glass border-0 text-muted <?php if($i===$page) echo 'bg-primary text-dark'; ?>" href="?<?php echo http_build_query(array_merge($_GET, ['page'=>$i])); ?>"><?php echo $i; ?></a>
                </li>
              <?php endfor; ?>
            </ul>
          </nav>
        <?php endif; ?>

      <?php else: ?>
        <div class="premium-card p-5 text-center mt-4">
          <i class="bi bi-search" style="font-size:3rem; color:var(--primary)"></i>
          <h4 class="mt-3">NO RESULTS FOUND</h4>
          <p class="text-muted">WE COULDN'T FIND ANYTHING MATCHING YOUR SEARCH.</p>
          <a href="shop.php" class="btn-premium btn-glow mt-3 px-5">BACK TO STORE</a>
        </div>
      <?php endif; ?>
    </main>

  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


