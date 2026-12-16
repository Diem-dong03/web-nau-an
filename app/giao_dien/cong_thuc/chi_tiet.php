<article><div class="photo"><img src="<?=e($item['image'])?>" alt="<?=e($item['title'])?>"><?php saveButton($item)?></div>
<section><b><?=e($item['category'])?></b><h1><?=e($item['title'])?></h1>
<p>Chia sẻ bởi <?=e($item['author'])?></p><?php meta($item)?>
<?php if($uid && $uid===$item['owner']):?><a class="btn" href="?p=edit&id=<?=$id?>">Sửa công thức</a><?php endif?>
<h2>Nguyên liệu</h2><ul><?php foreach(explode("\n",$item['ingredients']) as $line) echo '<li>'.e($line).'</li>';?></ul></section>
<section><h2>Cách làm</h2><ol><?php foreach(explode("\n",$item['steps']) as $line) if(trim($line)!=='')echo '<li>'.e($line).'</li>';?></ol>
<?php if($item['source']):?><a href="<?=e($item['source'])?>">Ảnh và công thức tham khảo từ HowToCook ↗</a><?php endif?></section></article>
