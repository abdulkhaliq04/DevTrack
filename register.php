<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
if (is_logged_in()) { header('Location: dashboard.php'); exit; }

$errors = [];
$username = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if (strlen($username) < 3 || strlen($username) > 50) $errors[] = 'Username must be between 3 and 50 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must contain at least 8 characters.';

    if (!$errors) {
        $check = $pdo->prepare('SELECT uid FROM users WHERE username = ? OR email = ?');
        $check->execute([$username, $email]);
        if ($check->fetch()) {
            $errors[] = 'That username or email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (username, password, email) VALUES (?, ?, ?)');
            $insert->execute([$username, $hash, $email]);
            flash('Account created. You can now log in.');
            header('Location: login.php');
            exit;
        }
    }
}
$pageTitle = 'Create account';
require 'includes/header.php';
?>
<section class="form-layout"><div class="form-intro"><p class="eyebrow">JOIN DEVTRACK</p><h1>Create your<br><span>workspace.</span></h1><p>Register to create and manage your own software projects.</p></div>
<form class="form-card" method="post">
  <h2>Create account</h2><p class="form-subtitle">Enter your details below.</p>
  <?php foreach ($errors as $error): ?><div class="notice error"><?= e($error) ?></div><?php endforeach; ?>
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <label>Username<input name="username" required minlength="3" maxlength="50" autocomplete="username" value="<?= e($username) ?>"></label>
  <label>Email address<input name="email" type="email" required autocomplete="email" value="<?= e($email) ?>"></label>
  <label>Password<input name="password" type="password" required minlength="8" autocomplete="new-password"></label>
  <button class="button button-primary button-full" type="submit">Create account</button>
  <p class="form-foot">Already registered? <a href="login.php">Log in</a></p>
</form></section>
<?php require 'includes/footer.php'; ?>
