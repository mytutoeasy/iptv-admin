<?php
require __DIR__ . '/../app/bootstrap.php';
require_login();
$stats = [
 'playlists' => (int)db()->query('SELECT COUNT(*) FROM playlists')->fetchColumn(),
 'channels' => (int)db()->query('SELECT COUNT(*) FROM channels')->fetchColumn(),
 'categories' => (int)db()->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
];
layout_start('Dashboard');
?>
<div class="row g-3">
<?php foreach ($stats as $label=>$value): ?>
<div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="text-secondary text-uppercase small"><?=e($label)?></div><div class="display-6 fw-semibold"><?=$value?></div></div></div></div>
<?php endforeach; ?>
</div>
<div class="card mt-4"><div class="card-body"><h2 class="h5">Quick actions</h2><a class="btn btn-primary me-2" href="playlists.php">Manage playlists</a><a class="btn btn-outline-primary" href="channels.php">Browse channels</a></div></div>
<?php layout_end(); ?>