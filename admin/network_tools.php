<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Network Diagnostics';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$output = '';
$host = '';
$msg = '';

// VULNERABILITY: OS Command Injection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['host'])) {
    $host = $_POST['host'];
    $tool = $_POST['tool'];
    
    // NO SANITIZATION: User input directly passed to shell_exec
    if ($tool === 'ping') {
        $cmd = "ping -c 3 " . $host;
        // On windows it would be "ping -n 3 " . $host;
        // Trying to auto-detect OS for realistic feel
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $cmd = "ping -n 3 " . $host;
        }
    } elseif ($tool === 'nslookup') {
        $cmd = "nslookup " . $host;
    }

    $output = shell_exec($cmd);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Network Diagnostics | Admin</title>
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
        <h1 class="fw-800 h3 mb-1">Network <span class="text-gradient">Diagnostics</span></h1>
        <p class="text-muted small mb-0">Troubleshoot connectivity issues directly from the server.</p>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-lg-5">
        <div class="card glass border-0 rounded-4 p-4">
          <h5 class="fw-700 mb-4">Command Terminal</h5>
          <form method="POST">
            <div class="mb-3">
              <label class="form-label small fw-600">Tool Selection</label>
              <select name="tool" class="form-select">
                <option value="ping">Ping (Connectivity)</option>
                <option value="nslookup">NSLookup (DNS)</option>
              </select>
            </div>
            <div class="mb-4">
              <label class="form-label small fw-600">Target Host / IP</label>
              <input type="text" name="host" class="form-control" placeholder="google.com" value="<?php echo htmlspecialchars($host); ?>" required>
              <small class="text-muted mt-2 d-block" style="font-size:11px;">The server will execute the command on this target.</small>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-700">
               <i class="bi bi-terminal me-2"></i>EXECUTE COMMAND
            </button>
          </form>
          
          <div class="mt-4 p-3 rounded-4" style="background:rgba(255,193,7,0.05); border:1px solid rgba(255,193,7,0.1)">
             <small class="text-warning small d-flex gap-2">
               <i class="bi bi-exclamation-triangle-fill"></i> Use this tool responsibly. External pings are monitored.
             </small>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="card glass border-0 rounded-4 p-4 h-100" style="background: #050510;">
          <h5 class="fw-700 mb-4 text-dark">Console Output</h5>
          <?php if($output): ?>
            <div class="mb-0">
               <pre style="font-family: 'Courier New', Courier, monospace; color: #00ff00; font-size: 12px; margin: 0; white-space: pre-wrap;"><?php echo htmlspecialchars($output); ?></pre>
            </div>
          <?php else: ?>
            <div class="text-center py-5 text-muted">
               <i class="bi bi-code-square" style="font-size:3rem;"></i>
               <p class="mt-2" style="font-family: 'Courier New', monospace;">[TERMINAL READY]</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>




