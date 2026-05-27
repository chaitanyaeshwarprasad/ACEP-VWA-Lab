<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Security Lab Hub';
$base = BASE_URL;
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5">
  <div class="text-center mb-5">
    <h1 class="display-6 fw-800">ACEP <span class="text-gradient">Security Lab</span></h1>
    <p class="text-muted mx-auto" style="max-width: 640px;">Practice intentionally vulnerable features in order. Open <strong>ACEP_MASTER_GUIDE.md</strong> in the project folder — Part 0 (setup) and Part 1 (Labs 01–24, step-by-step + Burp).</p>
    <p class="small text-muted">Admin: <code>admin</code> / <code>admin123</code> · User: <code>user</code> / <code>user123</code></p>
  </div>

  <div class="row g-4">
    <?php
    $modules = [
      ['level' => 'Beginner', 'color' => 'success', 'labs' => [
        ['SQL Injection — Login bypass', $base . 'user/login.php', 'Lab 01'],
        ['Reflected XSS — Shop search', $base . 'products/shop.php?q=%3Cscript%3Ealert(1)%3C/script%3E', 'Lab 05'],
        ['SQL Injection — Product ID', $base . 'products/product.php?id=8%20AND%201=2', 'Lab 06'],
        ['Track Order SQLi (guest)', $base . 'products/track_order.php?order_id=1', 'Lab 06b'],
        ['Open Redirect', $base . 'user/login.php?redirect=https://example.com', 'Lab 03'],
        ['Weak MD5 passwords', $base . 'user/login.php', 'Lab 02'],
      ]],
      ['level' => 'Intermediate', 'color' => 'warning', 'labs' => [
        ['UNION SQLi (id=)', $base . 'products/product.php?id=-1%20UNION%20SELECT%201,2,3,4,5,6,7,8', 'Lab 09'],
        ['Blind SQLi (time)', $base . 'products/shop.php?filter=(SELECT%201%20FROM%20(SELECT%20SLEEP(5))x)', 'Lab 10'],
        ['Stored XSS — Reviews', $base . 'products/product.php?id=1', 'Lab 07'],
        ['OTP bypass (Burp JSON)', $base . 'user/profile.php', 'Lab 12'],
        ['Cookie admin bypass', $base . 'user/logout.php', 'Lab 11'],
        ['IDOR — Orders', $base . 'user/order_detail.php?id=1', 'Lab 09'],
        ['IDOR — API', $base . 'api/user.php?id=1', 'Lab 10'],
      ]],
      ['level' => 'Advanced', 'color' => 'danger', 'labs' => [
        ['Broken Access Control — Admin', $base . 'admin/index.php', 'Lab 15'],
        ['Directory Traversal', $base . 'view_manual.php?file=../../config/db.php', 'Lab 18'],
        ['Command Injection', $base . 'admin/network_tools.php', 'Lab 14'],
        ['SSRF', $base . 'admin/fetch_image.php?url=http://127.0.0.1/', 'Lab 19'],
        ['File Upload RCE', $base . 'admin/file_manager.php', 'Lab 13'],
        ['Price tampering', $base . 'cart/checkout.php', 'Lab 17'],
        ['Mass Assignment', $base . 'user/register.php', 'Lab 16'],
      ]],
    ];
    foreach ($modules as $mod): ?>
    <div class="col-lg-4">
      <div class="premium-card p-4 h-100">
        <span class="badge bg-<?php echo $mod['color']; ?> mb-3"><?php echo $mod['level']; ?></span>
        <ul class="list-unstyled mb-0 small">
          <?php foreach ($mod['labs'] as $lab): ?>
          <li class="mb-3 pb-3 border-bottom border-secondary border-opacity-10">
            <span class="text-muted d-block" style="font-size:0.65rem;"><?php echo $lab[2]; ?></span>
            <a href="<?php echo $lab[1]; ?>" class="fw-700 text-decoration-none"><?php echo $lab[0]; ?></a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="text-center mt-5">
    <a href="<?php echo $base; ?>index.php" class="btn btn-outline-primary">Back to Store</a>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
