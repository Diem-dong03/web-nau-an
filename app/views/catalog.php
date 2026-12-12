<?php
if ($featured) require __DIR__.'/carousel.php';
$heading=match($page){'saved'=>'Món yêu thích','mine'=>'Món của tôi',default=>$q!==''?'Kết quả tìm kiếm':'Khám phá công thức'};
?>
<h2 id="list"><?=$heading?></h2>
<div class="filters"><?php foreach(array_merge([''],$categories) as $c):?>
<a class="<?=$cat===$c?'chosen':''?>" href="?<?=e(http_build_query(['p'=>$page,'cat'=>$c,'q'=>$q]))?>#list"><?=e($c?:'Tất cả')?></a>
<?php endforeach?></div>
<div class="grid">
<?php $count=0;
foreach ($recipes as $r):
$count++;?>
<div class="card"><a href="?p=detail&id=<?=$r['id']?>">
<img loading="lazy" src="<?=e($r['image'])?>" alt="<?=e($r['title'])?>">
<div class="info"><b><?=e($r['category'])?></b><h3><?=e($r['title'])?></h3><?php meta($r)?></div></a>
<?php saveButton($r)?></div>
<?php endforeach?></div>
<?php if(!$count):?><p>Chưa có món phù hợp. <a href="./">Xem tất cả công thức</a></p><?php endif?>
