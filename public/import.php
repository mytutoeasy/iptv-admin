<?php
require __DIR__ . '/../app/bootstrap.php'; require_login();
$id=(int)($_GET['id']??0); $q=db()->prepare('SELECT * FROM playlists WHERE id=?'); $q->execute([$id]); $playlist=$q->fetch();
if(!$playlist){http_response_code(404);exit('Playlist not found');}
function parse_m3u(string $body): array {
 $out=[]; $name=''; $logo=null; $group='Uncategorized'; $tvg=null;
 foreach(preg_split('/\r\n|\r|\n/',$body) as $line) {
  $line=trim($line); if(str_starts_with($line,'#EXTINF:')) {
   $name=trim(substr($line,strrpos($line,',')!==false?strrpos($line,',')+1:strlen($line)));
   if(preg_match('/tvg-logo="([^"]*)"/i',$line,$m))$logo=$m[1];
   if(preg_match('/group-title="([^"]*)"/i',$line,$m))$group=$m[1] ?: 'Uncategorized';
   if(preg_match('/tvg-id="([^"]*)"/i',$line,$m))$tvg=$m[1];
  } elseif($line!=='' && $line[0]!=='#' && $name!=='') {
   $out[]=['name'=>$name,'url'=>$line,'logo'=>$logo,'group'=>$group,'tvg'=>$tvg];
   $name='';$logo=null;$group='Uncategorized';$tvg=null;
  }
 }
 return $out;
}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $body='';
 if(!empty($_FILES['m3u']['tmp_name'])) {
  if($_FILES['m3u']['size']>10*1024*1024) $error='File exceeds 10 MB.';
  else $body=(string)file_get_contents($_FILES['m3u']['tmp_name']);
 } else {
  $url=$playlist['source_url'];
  if(!$url || !filter_var($url,FILTER_VALIDATE_URL) || !in_array(parse_url($url,PHP_URL_SCHEME),['http','https'],true)) $error='A valid HTTP(S) playlist URL is required.';
  else {
   $ch=curl_init($url); curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_MAXREDIRS=>3,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>30,CURLOPT_PROTOCOLS=>CURLPROTO_HTTP|CURLPROTO_HTTPS,CURLOPT_REDIR_PROTOCOLS=>CURLPROTO_HTTP|CURLPROTO_HTTPS]);
   $body=(string)curl_exec($ch); if(curl_errno($ch))$error='Download failed: '.curl_error($ch); curl_close($ch);
  }
 }
 if(!$error) {
  $items=parse_m3u($body);
  if(count($items)>5000)$items=array_slice($items,0,5000);
  $pdo=db();$pdo->beginTransaction();
  try {
   $cat=$pdo->prepare('INSERT INTO categories(name) VALUES(?) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)');
   $ins=$pdo->prepare('INSERT INTO channels(playlist_id,category_id,name,stream_url,logo_url,tvg_id) VALUES(?,?,?,?,?,?)');
   foreach($items as $item){$cat->execute([$item['group']]);$cid=(int)$pdo->lastInsertId();$ins->execute([$id,$cid,$item['name'],$item['url'],$item['logo'],$item['tvg']]);}
   $pdo->prepare('UPDATE playlists SET last_imported_at=NOW() WHERE id=?')->execute([$id]);$pdo->commit();flash(count($items).' channels imported.');
  } catch(Throwable $e){$pdo->rollBack();$error='Import failed. Check database logs.';}
  if(!$error){header('Location: channels.php');exit;}
 }
}
layout_start('Import playlist');
?>
<div class="card"><div class="card-body"><p>Playlist: <strong><?=e($playlist['name'])?></strong></p><p class="text-secondary">Import appends channels; it does not delete existing entries. Maximum import: 5,000 channels / 10 MB file.</p><?php if($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label class="form-label">Upload .m3u / .m3u8 file (optional)</label><input class="form-control mb-3" type="file" name="m3u" accept=".m3u,.m3u8,text/plain"><button class="btn btn-primary">Import uploaded file or fetch saved URL</button> <a href="playlists.php" class="btn btn-light">Cancel</a></form></div></div>
<?php layout_end(); ?>