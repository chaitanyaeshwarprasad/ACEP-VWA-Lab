<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Inventory Management';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$msg = '';
$err = '';

// Delete Product (CSRF vuln)
if (isset($_GET['delete'])) {
    $pid = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id = $pid");
    $msg = "Product deleted successfully.";
}

// Add Product (SQLi and XSS vuln)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image = $_POST['image'];

    // VULNERABILITY: SQL Injection
    $q = "INSERT INTO products (name, description, price, category, image) VALUES ('$name', '$desc', $price, '$category', '$image')";
    if (mysqli_query($conn, $q)) {
        $msg = "New product added to inventory.";
    } else {
        $err = "Database Error: " . mysqli_error($conn); // Disclosure
    }
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Inventory | Admin</title>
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
        <h1 class="fw-800 h3 mb-1">Stock <span class="text-gradient">Inventory</span></h1>
        <p class="text-muted small mb-0">Total products in database: <?php echo mysqli_num_rows($products); ?></p>
      </div>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProd">
        <i class="bi bi-plus-lg me-2"></i>ADD PRODUCT
      </button>
    </div>

    <?php if($msg): ?><div class="alert alert-success small mb-4 py-2"><?php echo $msg; ?></div><?php endif; ?>
    <?php if($err): ?><div class="alert alert-danger small mb-4 py-2"><?php echo $err; ?></div><?php endif; ?>

    <div class="premium-card border-0 shadow-sm p-4 overflow-hidden">
      <div class="table-responsive">
        <table class="table align-middle mb-0" style="border-collapse: separate; border-spacing: 0 10px;">
          <thead class="bg-light">
            <tr class="text-uppercase small fw-800" style="letter-spacing: 1px; color: var(--text-muted);">
              <th class="ps-4 border-0 pb-3">DEVICE ID</th>
              <th class="border-0 pb-3">HARDWARE INFO</th>
              <th class="border-0 pb-3">CATEGORY</th>
              <th class="border-0 pb-3">VALUATION</th>
              <th class="border-0 pb-3">STATUS</th>
              <th class="text-end pe-4 border-0 pb-3">OPERATIONS</th>
            </tr>
          </thead>
          <tbody>
            <?php while($p = mysqli_fetch_assoc($products)): ?>
            <tr class="bg-white" style="border-bottom: 1px solid var(--border);">
              <td class="ps-4 py-4">
                <span class="badge rounded-pill bg-light text-muted border px-3">#<?= $p['id']; ?></span>
              </td>
              <td class="py-4">
                <div class="d-flex align-items-center gap-3">
                  <div style="width: 50px; height: 50px; border-radius: 10px; overflow: hidden; background: #f8f9fa; border: 1px solid var(--border);">
                    <img src="<?= getProductImage($p['image']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                  </div>
                  <div>
                    <div class="fw-800 text-uppercase" style="font-size: 0.85rem;"><?= $p['name']; ?></div>
                    <div class="text-muted small" style="font-size: 0.7rem; max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= sanitize($p['description']); ?></div>
                  </div>
                </div>
              </td>
              <td class="py-4">
                <span class="small fw-700 text-primary text-uppercase" style="letter-spacing: 0.5px;"><?= $p['category']; ?></span>
              </td>
              <td class="py-4 fw-800"><?= formatPrice($p['price']); ?></td>
              <td class="py-4">
                <?php if($p['stock'] > 5): ?>
                  <span class="badge bg-success-subtle text-success px-3 py-2">IN STOCK (<?= $p['stock'] ?>)</span>
                <?php else: ?>
                  <span class="badge bg-danger-subtle text-danger px-3 py-2">LOW LIMIT (<?= $p['stock'] ?>)</span>
                <?php endif; ?>
              </td>
              <td class="text-end pe-4 py-4">
                <div class="d-flex justify-content-end gap-2">
                  <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-outline-primary btn-sm px-3 shadow-none fw-700">EDIT</a>
                  <a href="?delete=<?= $p['id']; ?>" class="btn btn-outline-danger btn-sm px-2 shadow-none" onclick="return confirm('Securely archive this asset?')"><i class="bi bi-trash"></i></a>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addProd" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content glass border-0 rounded-4 p-3 shadow-lg" style="background:var(--card-bg)">
      <div class="modal-header border-0 pb-0">
        <h5 class="fw-800">New Product</h5>
        <button type="button" class="btn-close " data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" placeholder="Product name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Specs, features..." required></textarea>
          </div>
          <div class="row g-3">
            <div class="col-md-6 mb-3">
              <label class="form-label">Price (₹)</label>
              <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Category</label>
              <input type="text" name="category" class="form-control" placeholder="Laptops, etc" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Image URL</label>
            <input type="text" name="image" class="form-control" placeholder="https://... or assets/img/..." value="assets/img/laptop.svg">
          </div>
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="add_product" class="btn btn-primary px-4">CREATE PRODUCT</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


