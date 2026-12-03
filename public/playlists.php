<?php
require __DIR__ . '/../app/bootstrap.php'; require_login();
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 if (($_POST['action'] ?? '')==='delete') { db()->prepare('DELETE FROM playlists WHERE id=?')->execute([(int)$_POST['id']]); flash('Playlist deleted.'); }
 else {
  $name=trim($_POST['name']??''); $url=trim($_POST['source_url']??'');
  if($name!=='') { db()->prepare('INSERT INTO playlists(name,source_url,source_type) VALUES(?,?,?)')->execute([$name,$url,'url']); flash('Playlist saved.'); }
 }
 header('Location: playlists.php'); exit;
}
$rows=db()->query('SELECT p.*, (SELECT COUNT(*) FROM channels c WHERE c.playlist_id=p.id) channel_count FROM playlists p ORDER BY p.id DESC')->fetchAll();
layout_start('Playlists');
?>
<div class="card mb-4"><div class="card-body"><h2 class="h5">Add playlist</h2><form method="post" class="row g-2"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="col-md-4"><input class="form-control" name="name" placeholder="Playlist name" required></div><div class="col-md-6"><input class="form-control" type="url" name="source_url" placeholder="M3U URL (keep credentials private)"></div><div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div></form></div></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Name</th><th>Source</th><th>Channels</th><th>Created</th><th></th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['source_type'])?></td><td><?=$r['channel_count']?></td><td><?=e($r['created_at'])?></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="import.php?id=<?=$r['id']?>">Import M3U</a><form method="post" class="d-inline" onsubmit="return confirm('Delete playlist?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="5" class="text-center text-secondary py-4">No playlists yet.</td></tr><?php endif; ?></tbody></table></div></div>
<?php layout_end(); ?>