<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
if (is_logged_in()) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT uid, username, password FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$user['uid'];
        $_SESSION['username'] = $user['username'];
        flash('Welcome back, ' . $user['username'] . '.');
        header('Location: dashboard.php');
        exit;
    }
    $error = 'The username or password is incorrect.';
}
$pageTitle = 'Log in';
require 'includes/header.php';
?>
<section class="form-layout"><div class="form-intro"><p class="eyebrow">YOUR PROJECTS, IN ONE PLACE</p><h1>Welcome<br><span>back.</span></h1><p>Sign in to keep your project work organised.</p></div>
<form class="form-card" method="post">
  <h2>Log in</h2><p class="form-subtitle">Use your DevTrack account.</p>
  <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <label>Username<input name="username" required autocomplete="username"></label>
  <label>Password<input name="password" type="password" required autocomplete="current-password"></label>
  <button class="button button-primary button-full" type="submit">Log in</button>
  <p class="form-foot">New to DevTrack? <a href="register.php">Create an account</a></p>
</form></section>
<?php require 'includes/footer.php'; ?>
