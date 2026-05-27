<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Edit Inventory Item';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image = $_POST['image'];
    $stock = $_POST['stock'];

    // VULNERABILITY: SQL Injection
    $q = "UPDATE products SET name='$name', description='$desc', price=$price, category='$category', image='$image', stock=$stock WHERE id=$id";
    if (mysqli_query($conn, $q)) {
        $msg = "Product details updated successfully.";
    } else {
        $err = "Database Error: " . mysqli_error($conn);
    }
}

$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
if (!$p) redirect('products.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product | ACEP ADMIN</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="admin-layout">
  <?php include __DIR__ . '/sidebar.php'; ?>
  
  <main class="admin-main">
    <div class="mb-5 d-flex align-items-center">
      <a href="products.php" class="btn btn-outline-secondary btn-sm me-3"><i class="bi bi-arrow-left"></i></a>
      <div>
        <h1 class="fw-800 h3 mb-1">Edit <span class="text-gradient">Hardware</span></h1>
        <p class="text-muted small">Update product specifications for ID #<?= $id ?></p>
      </div>
    </div>

    <?php if($msg): ?><div class="alert alert-success small py-2"><?= $msg ?></div><?php endif; ?>
    <?php if($err): ?><div class="alert alert-danger small py-2"><?= $err ?></div><?php endif; ?>

    <div class="premium-card p-5">
      <form method="POST">
        <div class="row g-4">
          <div class="col-md-8">
            <div class="mb-4">
              <label class="form-label">Product Title</label>
              <input type="text" name="name" class="form-control py-2" value="<?= htmlspecialchars($p['name']) ?>" required>
            </div>
            <div class="mb-4">
              <label class="form-label">Technical Description</label>
              <textarea name="description" class="form-control" rows="8" required><?= htmlspecialchars($p['description']) ?></textarea>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="mb-4">
              <label class="form-label">Preview</label>
              <div class="border rounded-4 overflow-hidden mb-3" style="aspect-ratio: 4/3; background: #f8f9fa;">
                <img src="<?= getProductImage($p['image']) ?>" id="imgPreview" style="width:100%; height:100%; object-fit:cover;">
              </div>
              <label class="form-label small text-muted">Image URL / Path</label>
              <input type="text" name="image" class="form-control py-2 small" value="<?= htmlspecialchars($p['image']) ?>" oninput="document.getElementById('imgPreview').src=this.value">
            </div>

            <div class="row g-3">
              <div class="col-6">
                <label class="form-label">Price</label>
                <div class="input-group">
                  <span class="input-group-text">₹</span>
                  <input type="number" step="0.01" name="price" class="form-control" value="<?= $p['price'] ?>" required>
                </div>
              </div>
              <div class="col-6">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" value="<?= $p['stock'] ?>" required>
              </div>
            </div>

            <div class="mt-4">
              <label class="form-label">Department / Category</label>
              <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($p['category']) ?>" required>
            </div>

            <button type="submit" name="update_product" class="btn-premium btn-glow w-100 py-3 mt-5 shadow-sm">
                <i class="bi bi-save me-2"></i>SAVE CHANGES
            </button>
          </div>
        </div>
      </form>
    </div>
  </main>
</div>
</body>
</html>
