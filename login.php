<?php
require 'config.php';
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 verify_csrf();
 $stmt = $pdo->prepare("SELECT id, name, password_hash FROM admins WHERE email = ?");
 $stmt->execute([trim($_POST['email'] ?? '')]); $admin = $stmt->fetch();
 if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
   session_regenerate_id(true); $_SESSION['admin_id'] = $admin['id']; $_SESSION['admin_name'] = $admin['name'];
   header('Location: index.php'); exit;
 }
 $error = 'Invalid email or password.';
}
$pageTitle='Admin Login'; require 'includes/header.php';
?>
<div class="auth-layout"><section class="auth-art"><p class="eyebrow">BETTER DATA. BETTER DECISIONS.</p><h1>Understand your village, one household at a time.</h1><p>Keep community records organised and make survey administration simpler.</p><div class="art-leaf">✳</div></section>
<section class="auth-card"><p class="eyebrow">SECURE ACCESS</p><h2>Welcome back</h2><p class="muted">Sign in to your VillageConnect dashboard.</p>
<?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Email address<input type="email" name="email" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn btn-primary full">Sign in</button></form><p class="hint">First time? Import the database schema and create an administrator using the setup instructions in README.md.</p></section></div>
<?php require 'includes/footer.php'; ?>
