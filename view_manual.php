<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Product Manual';

$file = isset($_GET['file']) ? $_GET['file'] : 'welcome.txt';

// VULNERABILITY: Directory Traversal (LFI/Path Traversal)
// Directly reading from the filesystem based on user input
$baseDir = __DIR__ . '/manuals/';
if (!file_exists($baseDir)) {
    mkdir($baseDir, 0777, true);
    file_put_contents($baseDir . 'welcome.txt', "Welcome to ACEP Shop!\n\nThis manual directory contains product guides and assembly instructions for all your tech gadgets.\n\nBrowse carefully.");
}

$filePath = $baseDir . $file;
$content = "File not found.";

if (file_exists($filePath)) {
    $content = file_get_contents($filePath);
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card glass border-0 rounded-4 p-5 shadow-lg">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary border-opacity-10">
          <div>
            <h2 class="fw-800 h3 mb-1">Product <span class="text-gradient">Manual</span></h2>
            <p class="text-muted small mb-0">File: <?php echo htmlspecialchars($file); ?></p>
          </div>
          <i class="bi bi-file-earmark-text text-primary" style="font-size:3rem;"></i>
        </div>

        <div class="bg-light bg-opacity-25 p-4 rounded-4" style="border: 1px solid var(--border); min-height: 400px; font-family: 'Courier New', Courier, monospace; color: var(--text-muted); line-height: 1.6; white-space: pre-wrap;">
<?php echo htmlspecialchars($content); ?>
        </div>

        <div class="mt-4 text-center">
          <a href="index.php" class="btn btn-outline-primary px-5">BACK TO STORE</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>


