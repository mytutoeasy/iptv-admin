<?php
require __DIR__ . '/../app/bootstrap.php'; require_login();
$stmt=db()->prepare('SELECT * FROM channels WHERE id=?');$stmt->execute([(int)($_GET['id']??0)]);$channel=$stmt->fetch();if(!$channel){http_response_code(404);exit('Channel not found');}
layout_start('Channel player');
?>
<div class="card"><div class="card-body"><h2 class="h5"><?=e($channel['name'])?></h2><video id="video" controls playsinline class="w-100 bg-black rounded" style="max-height:65vh"></video><p class="small text-secondary mt-3">Playback support depends on the stream format and browser. Only play streams you are authorized to access.</p></div></div>
<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script><script>
const video=document.getElementById('video'), src=<?=json_encode($channel['stream_url'],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
if(video.canPlayType('application/vnd.apple.mpegurl')){video.src=src;}
else if(window.Hls && Hls.isSupported()){const hls=new Hls();hls.loadSource(src);hls.attachMedia(video);}
else{document.querySelector('.card-body').insertAdjacentHTML('beforeend','<div class="alert alert-warning mt-3">This browser cannot play HLS streams.</div>');}
</script>
<?php layout_end(); ?>