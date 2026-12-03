<?php
require __DIR__ . '/../app/bootstrap.php';
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 verify_csrf();
 $stmt = db()->prepare('SELECT * FROM admins WHERE email = ?');
 $stmt->execute([trim($_POST['email'] ?? '')]);
 $admin = $stmt->fetch();
 if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
   session_regenerate_id(true); $_SESSION['admin_id'] = $admin['id']; $_SESSION['admin_name'] = $admin['name'];
   header('Location: index.php'); exit;
 }
 $error = 'Invalid email or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sign in · IPTV Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/app.css" rel="stylesheet"></head><body class="login-bg"><div class="login-card"><h1 class="h3 mb-1">IPTV Admin</h1><p class="text-secondary mb-4">Sign in to your control panel</p><?php if($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Password</label><input class="form-control mb-4" type="password" name="password" required><button class="btn btn-primary w-100">Sign in</button></form></div></body></html>