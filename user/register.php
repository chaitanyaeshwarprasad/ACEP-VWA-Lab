<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Register';

$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email    = $_POST['email']    ?? '';
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters.';
    } else {
        $hashed = md5($password);  // Weak MD5 hashing
        // Mass Assignment: role can be overridden via POST
        $role = isset($_POST['role']) ? $_POST['role'] : 'user';

        // SQL Injection - no prepared statements
        $q = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed', '$role')";
        if (mysqli_query($conn, $q)) {
            header('Location: ' . BASE_URL . 'user/login.php?registered=1');
            exit;
        } else {
            // Information disclosure - raw DB error shown
            $error = 'Registration failed: ' . mysqli_error($conn);
        }
    }
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="auth-wrapper">
  <div class="auth-card">

    <!-- Header -->
    <div class="text-center mb-4">
      <h1 class="brand-logo" style="font-size:1.8rem;">Create Account</h1>
      <p style="color:var(--text-muted);font-size:0.88rem;">Join the ACEP Shop community</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger mb-3"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="" id="registerForm">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" id="regUsername" class="form-control"
               placeholder="Choose a username" required
               value="<?php echo htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" id="regEmail" class="form-control"
               placeholder="you@example.com" required
               value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" id="regPassword" class="form-control"
               placeholder="Min 6 characters" required>
        <!-- Password strength bar -->
        <div class="mt-2" style="height:4px;background:var(--border);border-radius:2px;overflow:hidden;">
          <div id="passBar" style="height:100%;width:0;transition:all 0.3s;background:var(--gradient);"></div>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" id="regConfirm" class="form-control"
               placeholder="Repeat your password" required>
      </div>
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="termsCheck" required>
        <label class="form-check-label" for="termsCheck" style="font-size:0.83rem;color:var(--text-muted);">
          I agree to the <a href="#" style="color:var(--primary);">Terms of Service</a> and <a href="#" style="color:var(--primary);">Privacy Policy</a>
        </label>
      </div>

      <button type="submit" class="btn btn-primary w-100 py-2" id="registerBtn">
        <i class="bi bi-person-check me-2"></i>Create Account
      </button>
    </form>

    <p class="text-center mt-3 mb-0" style="color:var(--text-muted);font-size:0.88rem;">
      Already have an account?
      <a href="<?php echo BASE_URL; ?>user/login.php" style="color:var(--primary);font-weight:600;">Sign in</a>
    </p>
  </div>
</div>

<script>
document.getElementById('regPassword').addEventListener('input', function () {
  var len = this.value.length;
  var bar = document.getElementById('passBar');
  bar.style.width = Math.min(len * 8, 100) + '%';
  bar.style.background = len < 4 ? '#ff1744' : len < 8 ? '#ffc107' : 'var(--gradient)';
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


