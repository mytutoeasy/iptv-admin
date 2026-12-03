<?php
require __DIR__ . '/../app/bootstrap.php'; require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();if(($_POST['action']??'')==='delete'){db()->prepare('DELETE FROM channels WHERE id=?')->execute([(int)$_POST['id']]);flash('Channel deleted.');}header('Location: channels.php');exit;}
$term=trim($_GET['q']??'');$sql='SELECT c.*,cat.name category FROM channels c LEFT JOIN categories cat ON cat.id=c.category_id';$args=[];
if($term!==''){$sql.=' WHERE c.name LIKE ?';$args[]='%'.$term.'%';}
$sql.=' ORDER BY c.id DESC LIMIT 300';$stmt=db()->prepare($sql);$stmt->execute($args);$rows=$stmt->fetchAll();
layout_start('Channels');
?>
<div class="card mb-3"><div class="card-body"><form class="d-flex gap-2"><input class="form-control" name="q" value="<?=e($term)?>" placeholder="Search channels"><button class="btn btn-primary">Search</button></form></div></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Channel</th><th>Category</th><th>TVG ID</th><th>Playback</th><th></th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><div class="d-flex align-items-center gap-2"><?php if($r['logo_url']): ?><img src="<?=e($r['logo_url'])?>" alt="" width="34" height="34" style="object-fit:contain"><?php endif; ?><strong><?=e($r['name'])?></strong></div></td><td><?=e($r['category']??'Uncategorized')?></td><td><?=e($r['tvg_id'])?></td><td><a class="btn btn-sm btn-outline-primary" href="player.php?id=<?=$r['id']?>">Open player</a></td><td class="text-end"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="5" class="text-center text-secondary py-4">No channels found.</td></tr><?php endif; ?></tbody></table></div></div>
<?php layout_end(); ?>