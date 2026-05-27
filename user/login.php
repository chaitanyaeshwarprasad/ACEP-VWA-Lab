<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Login';

$error   = '';
$success = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : BASE_URL . 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['redirect'])) {
        $redirect = $_POST['redirect'];
    }
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    $hashed   = md5($password);  // Weak hashing vulnerability

    // SQL Injection vulnerability - direct string interpolation
    $query = "SELECT * FROM users WHERE (username='$username' OR email='$username') AND password='$hashed'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        // Session Fixation - no session_regenerate_id()
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email']    = $user['email'];
        $_SESSION['role']     = $user['role'];

        // LAB VULNERABILITY: "Remember me" cookie stores role/user_id without signing.
        // Attackers can tamper with it to become admin.
        if ($remember) {
            $cookieVal = base64_encode($user['id'] . '|' . $user['username'] . '|' . $user['role']);
            setcookie('acep_auth', $cookieVal, time() + 3600 * 24 * 30, '/');
        }

        // Open redirect - no validation on redirect URL
        header('Location: ' . $redirect);
        exit;
    } else {
        // LAB: User enumeration — different messages reveal if account exists
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username='$username' OR email='$username' LIMIT 1");
        if ($check && mysqli_num_rows($check) > 0) {
            $error = 'Invalid password for this account.';
        } else {
            $error = 'No account found with that username or email.';
        }
    }
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="auth-wrapper">
  <div class="auth-card">

    <!-- Header -->
    <div class="text-center mb-4">
      <h1 class="brand-logo" style="font-size:1.8rem;">ACEP Shop</h1>
      <p style="color:var(--text-muted);font-size:0.88rem;">Sign in to your account</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger mb-3"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['registered'])): ?>
      <div class="alert alert-success mb-3">Account created! You can now sign in.</div>
    <?php endif; ?>
    <?php if (isset($_GET['logout'])): ?>
      <div class="alert alert-info mb-3">You have been logged out.</div>
    <?php endif; ?>

    <form method="POST" action="" id="loginForm">
      <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect, ENT_QUOTES, 'UTF-8'); ?>">
      <div class="mb-3">
        <label class="form-label">Username or Email</label>
        <input type="text" name="username" id="loginUser" class="form-control"
               placeholder="Enter username or email" required
               value="<?php echo htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <div class="mb-4">
        <label class="form-label d-flex justify-content-between">
          <span>Password</span>
          <a href="<?php echo BASE_URL; ?>user/forgot_password.php" style="color:var(--primary);font-size:0.8rem;">Forgot password?</a>
        </label>
        <input type="password" name="password" id="loginPass" class="form-control"
               placeholder="••••••••" required>
      </div>

      <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="1" id="rememberMe" name="remember">
          <label class="form-check-label small text-muted" for="rememberMe">Remember me</label>
        </div>
      </div>

      <button type="submit" class="btn btn-primary w-100 py-2 mb-3" id="loginBtn">
        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
      </button>
    </form>

    <p class="text-center mb-0" style="color:var(--text-muted);font-size:0.88rem;">
      Don't have an account?
      <a href="<?php echo BASE_URL; ?>user/register.php" style="color:var(--primary);font-weight:600;">Create one</a>
    </p>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


