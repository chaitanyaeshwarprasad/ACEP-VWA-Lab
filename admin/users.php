<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Customer Management';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$msg = '';
// Delete User (CSRF/Broken Access Control)
if (isset($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $uid");
    $msg = "User removed from system.";
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Registry | Admin</title>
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
        <h1 class="fw-800 h3 mb-1">Customer <span class="text-gradient">Registry</span></h1>
        <p class="text-muted small mb-0">Total registered users: <?php echo mysqli_num_rows($users); ?></p>
      </div>
    </div>

    <?php if($msg): ?><div class="alert alert-success small mb-4 py-2"><?php echo $msg; ?></div><?php endif; ?>

    <div class="card glass border-0 rounded-4 overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Username</th>
              <th>Email</th>
              <th>Role</th>
              <th>Joined</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while($u = mysqli_fetch_assoc($users)): ?>
            <tr>
              <td><span class="text-muted small">#<?php echo $u['id']; ?></span></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div style="width:32px; height:32px; border-radius:50%; background:var(--gradient); display:flex; align-items:center; justify-content:center; color:white; font-size:12px; font-weight:700;">
                    <?php echo strtoupper(substr($u['username'], 0, 1)); ?>
                  </div>
                  <span class="fw-600"><?php echo sanitize($u['username']); ?></span>
                </div>
              </td>
              <td class="small text-muted"><?php echo sanitize($u['email']); ?></td>
              <td>
                <span class="badge bg-<?php echo $u['role']==='admin'?'warning':'info';?> bg-opacity-10 text-<?php echo $u['role']==='admin'?'warning':'info';?> px-2 py-1">
                  <?php echo strtoupper($u['role']); ?>
                </span>
              </td>
              <td><span class="text-muted small"><?php echo date('d M Y', strtotime($u['created_at'])); ?></span></td>
              <td class="text-end">
                <a href="user_detail.php?id=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-primary px-2" title="View bio (XSS lab)"><i class="bi bi-eye"></i></a>
                <a href="?delete=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-danger px-2" onclick="return confirm('Remove this user and all associated data?')"><i class="bi bi-trash"></i></a>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>




