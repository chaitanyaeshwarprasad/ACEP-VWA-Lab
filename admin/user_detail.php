<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $id"));

if (!$user) {
    header('Location: users.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Bio | Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
<div class="admin-layout">
  <?php include __DIR__ . '/sidebar.php'; ?>
  <main class="admin-main p-4">
    <a href="users.php" class="small text-muted">&larr; Back to registry</a>
    <h1 class="h4 fw-800 mt-3"><?php echo sanitize($user['username']); ?> — Profile Bio</h1>
    <p class="text-muted small">LAB: Bio is rendered without escaping (stored XSS target).</p>
    <div class="premium-card p-4 mt-3">
      <?php echo $user['bio'] ?: '<em class="text-muted">No bio yet.</em>'; ?>
    </div>
  </main>
</div>
</body>
</html>
