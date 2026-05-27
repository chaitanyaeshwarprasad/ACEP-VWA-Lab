<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Forgot Password';

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    
    // Vulnerability: Predictable Token
    // The token is just an MD5 of the email + current hour
    // An attacker can easily guess the token for any user
    $token = md5($email . date('H'));
    
    // In a real app, we'd email this. Here we just display it or simulate it.
    // We'll "send" it by saving it to the session or a temp table (simulating).
    // For this lab, we'll just tell them to check their email (but provide the link in a comment for tester ease).
    $resetUrl = htmlspecialchars(BASE_URL . 'user/reset_password.php?email=' . urlencode($email) . '&token=' . urlencode($token), ENT_QUOTES, 'UTF-8');
    $hour = date('H');
    $msg = "If your email is in our system, a reset link has been sent."
        . "<div class='alert alert-warning small mt-3 mb-0'><strong>Lab — next steps:</strong>"
        . "<ol class='mb-0 ps-3'><li>Click the blue <strong>Open reset link</strong> below (do not type the URL yourself).</li>"
        . "<li>On the next page, copy the yellow <strong>OTP</strong> number into the form.</li>"
        . "<li>Complete reset in the <strong>same hour</strong> (token expires when the hour changes).</li></ol></div>"
        . "<br><small class='text-muted'>DEBUG (lab): Token = md5(email + hour) = md5(\""
        . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "\" + \"$hour\") = <code>"
        . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . "</code></small>"
        . "<br><a class='btn btn-sm btn-primary mt-2' href=\"$resetUrl\">Open reset link</a>";
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<div class="auth-wrapper">
  <div class="auth-card glass">
    <div class="text-center mb-4">
      <h4 class="fw-bold">Forgot Password</h4>
      <p class="text-muted small">Enter your email to receive a reset link.</p>
    </div>

    <?php if ($msg): ?><div class="alert alert-info"><?php echo $msg; ?></div><?php endif; ?>

    <form method="POST">
      <div class="mb-4">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
    </form>
    
    <p class="text-center mt-4 mb-0">
      <a href="login.php" class="text-muted small">Back to Login</a>
    </p>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>


