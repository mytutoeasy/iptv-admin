<?php
require __DIR__ . '/../app/bootstrap.php';
$count = (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
 verify_csrf();
 $name = trim($_POST['name'] ?? ''); $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
 $password = $_POST['password'] ?? '';
 if ($name && $email && strlen($password) >= 12) {
  $stmt=db()->prepare('INSERT INTO admins(name,email,password_hash) VALUES(?,?,?)');
  $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
  $message='Administrator created. Delete install.php now, then sign in.';
  $count=1;
 } else $message='Enter a name, valid email, and password of at least 12 characters.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Initial setup</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light"><div class="container py-5" style="max-width:520px"><div class="card card-body"><h1 class="h3">Initial administrator</h1><?php if($message): ?><div class="alert alert-info"><?=e($message)?></div><?php endif; ?><?php if($count===0): ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input class="form-control mb-3" name="name" placeholder="Full name" required><input class="form-control mb-3" name="email" type="email" placeholder="Email" required><input class="form-control mb-3" name="password" type="password" minlength="12" placeholder="Password (12+ characters)" required><button class="btn btn-primary">Create administrator</button></form><?php else: ?><p>Setup is complete. Remove this file from the server.</p><a href="login.php">Go to login</a><?php endif; ?></div></div></body></html>