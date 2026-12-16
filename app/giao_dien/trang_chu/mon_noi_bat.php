<div class="hero">
<?php foreach ($featured as $index => [$r, $intro]): ?>
<section style="--pic:url(<?=e($r['image'])?>)" <?=$index===0?'':'hidden'?>>
<strong><?=icon('spark')?> MÓN NGON HÔM NAY</strong>
<h1><?=e($r['title'])?></h1><p><?=$intro?></p><?php meta($r)?>
<a class="btn" href="?p=detail&id=<?=$r['id']?>">Xem công thức <?=icon('arrow')?></a>
</section><?php endforeach?>
<div class="controls"><button aria-label="Món trước" onclick="slide(-1)">‹</button><button aria-label="Món sau" onclick="slide(1)">›</button></div>
</div>
<script src="chuyen_anh.js" defer></script>
