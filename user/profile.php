<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'My Profile';

if (!isLoggedIn()) redirect(BASE_URL . 'user/login.php');

$user = getCurrentUser();
$msg  = '';
$err  = '';

// Stable lab OTP for this page visit (do not regenerate on every HTML render)
if (!isset($_SESSION['pw_change_otp'])) {
    $_SESSION['pw_change_otp'] = substr((string)time(), -6);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vulnerability: Mass Assignment
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $bio      = $_POST['bio']; // Vulnerability: Stored XSS
    // Vulnerability: IDOR on user_id
    $uid      = isset($_POST['user_id']) ? $_POST['user_id'] : $_SESSION['user_id'];

    $updatePw = '';
    if (!empty($_POST['new_password'])) {
        $otp = $_POST['otp'] ?? '';
        $clientVerified = ($_POST['otp_client_verified'] ?? '') === '1';
        // LAB FLAW: server trusts client flag set after JSON check (OTP bypass via Burp response edit).
        if (!$clientVerified && $otp !== ($_SESSION['pw_change_otp'] ?? '')) {
            $err = 'Invalid OTP for password change.';
        } else {
            $updatePw = ", password='" . md5($_POST['new_password']) . "'";
            unset($_SESSION['pw_change_otp']);
        }
    }

    // Vulnerability: Insecure Deserialization via cookies
    if (isset($_COOKIE['user_prefs'])) {
        try {
            $prefs = unserialize(base64_decode($_COOKIE['user_prefs']));
            if (isset($prefs['theme'])) $_SESSION['user_theme'] = $prefs['theme'];
        } catch (Exception $e) { }
    } else {
        $default_prefs = ['theme' => 'dark', 'notifications' => true];
        setcookie('user_prefs', base64_encode(serialize($default_prefs)), time() + 3600*24*30, '/');
    }

    if (!$err) {
      $q = "UPDATE users SET username='$username', email='$email', bio='$bio' $updatePw WHERE id=$uid";
    }
    if (!$err && mysqli_query($conn, $q)) {
        $_SESSION['username'] = $username;
        $msg = 'Profile updated successfully!';
        $user = getCurrentUser();
    } else {
        if (!$err) $err = 'Update failed: ' . mysqli_error($conn); // Error disclosure
    }
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5">
  <div class="row g-4">
    
    <!-- Sidebar -->
    <div class="col-lg-3">
      <div class="card glass p-4 text-center border-0 rounded-4">
        <div class="mb-3 position-relative d-inline-block mx-auto">
          <div style="width:100px; height:100px; border-radius:50%; background:var(--gradient); display:flex; align-items:center; justify-content:center; font-size:3rem; font-family:'Syne'; font-weight:800; color:white;">
            <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
          </div>
          <button class="btn btn-sm btn-primary position-absolute bottom-0 end-0 rounded-circle p-1" style="width:30px;height:30px;"><i class="bi bi-camera"></i></button>
        </div>
        <h4 class="fw-800 h5 mb-1"><?php echo sanitize($user['username']); ?></h4>
        <div class="text-muted small mb-3"><?php echo sanitize($user['email']); ?></div>
        <div class="badge bg-primary px-3 rounded-pill"><?php echo strtoupper($user['role']); ?></div>
      </div>

      <div class="list-group glass border-0 rounded-4 overflow-hidden mt-4">
        <a href="profile.php" class="list-group-item list-group-item-action active py-3 px-4"><i class="bi bi-person-circle me-3"></i>Profile Settings</a>
        <a href="orders.php" class="list-group-item list-group-item-action py-3 px-4"><i class="bi bi-bag-check me-3"></i>Order History</a>
        <a href="logout.php" class="list-group-item list-group-item-action py-3 px-4 text-danger"><i class="bi bi-box-arrow-right me-3"></i>Logout</a>
      </div>
    </div>

    <!-- Content -->
    <div class="col-lg-9">
      <?php if ($msg): ?><div class="alert alert-success small mb-4"><?php echo $msg; ?></div><?php endif; ?>
      <?php if ($err): ?><div class="alert alert-danger small mb-4"><?php echo $err; ?></div><?php endif; ?>

      <div class="card glass p-4 border-0 rounded-4 shadow-sm">
        <h5 class="fw-700 mb-4">Account Information</h5>
        <form method="POST">
          <!-- Vulnerability: IDOR on user_id -->
          <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
          
          <div class="row g-4">
            <div class="col-md-6">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" value="<?php echo sanitize($user['username']); ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email Address</label>
              <input type="email" name="email" class="form-control" value="<?php echo sanitize($user['email']); ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label">About me / Biography</label>
              <!-- Vulnerability: Stored XSS -->
              <textarea name="bio" class="form-control" rows="4" placeholder="Tell us about yourself..."><?php echo $user['bio']; ?></textarea>
              <small class="text-muted mt-1 d-block">This bio is displayed on your public profile.</small>
            </div>
            
            <hr class="border-secondary opacity-25">
            <h5 class="fw-700 mb-0">Security</h5>
            
            <div class="col-md-6">
              <label class="form-label">New Password</label>
              <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep current">
            </div>
            <div class="col-md-6">
              <label class="form-label">OTP</label>
              <input type="text" name="otp" id="profileOtp" class="form-control text-center" maxlength="6" placeholder="000000">
              <div class="alert alert-warning small mt-2 mb-0">
                <strong>Lab 12 hint:</strong> Password change calls <code>otp_verify.php</code> (JSON).
                Wrong OTP + Burp <strong>response</strong> edit → bypass.
                DEBUG OTP: <strong><?php echo htmlspecialchars($_SESSION['pw_change_otp']); ?></strong>
              </div>
            </div>
            <input type="hidden" name="otp_client_verified" id="otpClientVerified" value="">
            <div class="col-md-6 d-flex align-items-end">
               <button type="submit" class="btn btn-primary px-5 py-2 w-100">UPDATE PROFILE</button>
            </div>
          </div>
        </form>
      </div>

      <div class="card glass p-4 border-0 rounded-4 mt-4" style="background:rgba(255,255,255,0.02)">
        <h6 class="fw-700 mb-2">Connected Accounts</h6>
        <p class="text-muted small mb-0">Manage your connected social accounts and login methods.</p>
      </div>
    </div>

  </div>
</div>

<script>
(function () {
  const form = document.querySelector('form[method="POST"]');
  if (!form) return;
  form.addEventListener('submit', async function (e) {
    const pw = form.querySelector('[name="new_password"]');
    if (!pw || !pw.value.trim()) return;
    e.preventDefault();
    const otp = form.querySelector('[name="otp"]')?.value || '';
    const fd = new FormData();
    fd.append('otp', otp);
    const res = await fetch('<?php echo BASE_URL; ?>user/otp_verify.php', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    });
    const data = await res.json();
    if (data.valid || data.otp_valid || data.success) {
      document.getElementById('otpClientVerified').value = '1';
      form.submit();
    } else {
      alert(data.message || 'Invalid OTP');
    }
  });
})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


