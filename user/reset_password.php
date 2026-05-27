<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Reset Password';

// GET or POST (form must keep email/token on submit — students often lose query string on POST)
$email = trim($_REQUEST['email'] ?? '');
$token = trim($_REQUEST['token'] ?? '');
$err = '';
$msg = '';

// Check if token is valid (Predictable Token logic: md5(email + current hour 00–23))
$expectedToken = $email !== '' ? md5($email . date('H')) : '';

if ($email === '' || $token === '' || $token !== $expectedToken) {
    $err = "Invalid or expired token. Use the reset link from Forgot Password (same hour).";
}

// OTP for password reset (applies during password change)
if (!$err && !isset($_SESSION['pw_reset_otp'])) {
    // Predictable OTP for lab simplicity: last 6 digits of Unix time
    $_SESSION['pw_reset_otp'] = substr((string)time(), -6);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$err) {
    $newPass = $_POST['password'] ?? '';
    $otp = $_POST['otp'] ?? '';
    if ($otp !== ($_SESSION['pw_reset_otp'] ?? '')) {
        $err = "Invalid OTP.";
    } elseif ($newPass === '') {
        $err = "Password is required.";
    } else {
        $hashed = md5($newPass);
        // Vulnerability: IDOR/Logic flaw - we update based on email without double checking session
        mysqli_query($conn, "UPDATE users SET password = '$hashed' WHERE email = '" . mysqli_real_escape_string($conn, $email) . "'");
        $msg = "Password reset successful! <a href='login.php'>Login here</a>";
        unset($_SESSION['pw_reset_otp']);
    }
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<div class="auth-wrapper">
  <div class="auth-card glass">
    <div class="text-center mb-4">
      <h4 class="fw-bold">Set New Password</h4>
      <p class="text-muted small">Choose a strong password for your account.</p>
    </div>

    <?php if ($err): ?><div class="alert alert-danger"><?php echo $err; ?></div><?php endif; ?>
    <?php if ($msg): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>

    <?php if (!$err && !$msg): ?>
    <div class="alert alert-warning small mb-3">
      <strong>Lab hint:</strong> Copy this OTP into the field below (same page — do not refresh).
      OTP = <strong class="fs-5"><?php echo htmlspecialchars($_SESSION['pw_reset_otp'] ?? ''); ?></strong>
    </div>
    <form method="POST" action="reset_password.php">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>">
      <div class="mb-4">
        <label class="form-label">New Password</label>
        <input type="password" name="password" class="form-control" placeholder="e.g. NewPass123" required>
      </div>
      <div class="mb-4">
        <label class="form-label">OTP (6 digits)</label>
        <input type="text" name="otp" class="form-control text-center" maxlength="6" placeholder="123456" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Reset Password</button>
    </form>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


