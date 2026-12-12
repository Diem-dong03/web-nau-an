<?php
require __DIR__.'/../app.php';
$q=trim((string)($_GET['q']??''));
$cat=(string)($_GET['cat']??'');
function icon($key){
    $paths=[
    'chef'=>'M6 16V12a5 5 0 0 1 1-10 6 6 0 0 1 10 0 5 5 0 0 1 1 10v9H6v-5h12M10 12l-1-3m5 3 1-3',
    'clock'=>'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0M12 6v6l4 2',
    'people'=>'M15 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0M3 21a8 7 0 0 1 16 0M18 4q6 4 0 7m1 4q3 1 3 5',
    'heart'=>'M12 21 3 12C-3 4 7-1 12 6c5-7 15-2 9 6Z',
    'search'=>'M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0m-2 6 6 6',
    'arrow'=>'M3 12h18m-7-7 7 7-7 7',
    'plus'=>'M12 4v16M4 12h16',
    'spark'=>'M10 3Q10 12 2 13q8 1 8 9 1-8 8-9-7-1-8-10M19 1v7m-3-3h6'];
    return '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="'.$paths[$key].'"/></svg>';
}
function meta($r){echo '<div class="meta">'.icon('clock').$r['minutes'].' phút <i></i>'.icon('people').$r['servings'].' người</div>';}
function saveButton($r){
    $link=$_GET;$link['id']=$r['id'];?>
    <form method="post" class="save" action="?<?=e(http_build_query($link))?>"><?php csrf()?>
    <button aria-label="<?=$r['liked']?'Bỏ yêu thích':'Lưu yêu thích'?>" class="<?=$r['liked']?'liked':''?>"><?=icon('heart')?></button></form>
<?php } ?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bếp Nhà · Chia sẻ công thức nấu ăn</title><link rel="stylesheet" href="style.css"></head>
<body><header><nav>
<a class="logo" href="./"><?=icon('chef')?>Bếp Nhà</a>
<a class="<?=$page==='home'?'active':''?>" href="./">Khám phá</a>
<a class="<?=$page==='saved'?'active':''?>" href="?p=saved">Yêu thích</a>
<form class="search" action="./"><?=icon('search')?><input name="q" aria-label="Tìm kiếm" value="<?=e($q)?>" placeholder="Tìm món ăn, nguyên liệu…"></form>
<a class="btn" aria-label="Đăng món" href="?p=edit"><?=icon('plus')?>Đăng món</a>
<?php if($uid):?><details><summary><?=e($user)?></summary><aside><a href="?p=mine">Món của tôi</a><form method="post"><?php csrf()?><button name="action" value="logout">Đăng xuất</button></form></aside></details>
<?php else:?><a href="?p=login">Đăng nhập</a><?php endif?>
</nav></header><main>
<?php if(isset($error)):?><p class="error"><?=e($error)?></p><?php endif;
if(in_array($page,['login','register'])):
$reg=$page==='register';?>
<form class="panel" method="post"><?php csrf()?>
<h1><?=$reg?'Tạo tài khoản':'Đăng nhập'?></h1>
<?php if($reg):?><label>Tên hiển thị<input name="name" maxlength="50" required value="<?=e(field('name'))?>"></label><?php endif?>
<label>Email<input name="email" type="email" required value="<?=e(field('email'))?>"></label>
<label>Mật khẩu<input name="password" type="password" required <?=$reg?'minlength="8" placeholder="Ít nhất 8 ký tự"':''?>></label>
<button class="btn"><?=$reg?'Đăng ký':'Đăng nhập'?></button>
<a href="?p=<?=$reg?'login':'register'?>"><?=$reg?'Đã có tài khoản? Đăng nhập':'Chưa có tài khoản? Đăng ký'?></a></form>
<?php elseif($page==='edit'):
$v=fn($k)=>e($_POST[$k]??$item[$k]??'');?>
<form method="post" class="panel wide" enctype="multipart/form-data"><?php csrf()?>
<h1><?=$id?'Sửa công thức':'Chia sẻ công thức'?></h1>
<label>Tên món<input required maxlength="100" name="title" value="<?=$v('title')?>"></label>
<label>Danh mục<select name="category"><?php foreach($categories as $c):?><option <?=$v('category')===e($c)?'selected':''?>><?=e($c)?></option><?php endforeach?></select></label>
<label>Thời gian (phút)<input type="number" min="1" max="1440" name="minutes" required value="<?=$v('minutes')?>"></label>
<label>Khẩu phần (người)<input type="number" min="1" max="100" name="servings" required value="<?=$v('servings')?>"></label>
<label>Ảnh món ăn (tối đa 2 MB) <input name="photo" type="file" accept="image/jpeg,image/png,image/webp" <?=$id?'':'required'?>></label>
<?php foreach(['ingredients'=>'Nguyên liệu và định lượng','steps'=>'Cách làm'] as $k=>$label):?>
<label><?=$label?> (mỗi mục một dòng)<textarea name="<?=$k?>" rows="6" required><?=$v($k)?></textarea></label>
<?php endforeach?>
<button class="btn">Lưu công thức</button>
<?php if($id):?><button class="error" name="action" value="delete" formnovalidate onclick="return confirm('Xóa công thức này?')">Xóa món</button><?php endif?></form>
<?php elseif($page==='detail'):?>
<article><div class="photo"><img src="<?=e($item['image'])?>" alt="<?=e($item['title'])?>"><?php saveButton($item)?></div>
<section><b><?=e($item['category'])?></b><h1><?=e($item['title'])?></h1>
<p>Chia sẻ bởi <?=e($item['author'])?></p><?php meta($item)?>
<?php if($uid && $uid===$item['owner']):?><a class="btn" href="?p=edit&id=<?=$id?>">Sửa công thức</a><?php endif?>
<h2>Nguyên liệu</h2><ul><?php foreach(explode("\n",$item['ingredients']) as $line) echo '<li>'.e($line).'</li>';?></ul></section>
<section><h2>Cách làm</h2><ol><?php foreach(explode("\n",$item['steps']) as $line) if(trim($line)!=='')echo '<li>'.e($line).'</li>';?></ol>
<?php if($item['source']):?><a href="<?=e($item['source'])?>">Ảnh và công thức tham khảo từ HowToCook ↗</a><?php endif?></section></article>
<?php else:
if($page==='home'&&!$q&&!$cat):?>
<div class="hero">
<?php foreach([8=>'Tôm ngọt săn chắc, quyện trong lớp sốt gừng hành thơm nồng, đậm đà đưa cơm.',7=>'Gà vàng giòn, sốt teriyaki mặn ngọt ăn cùng cơm nóng.',5=>'Bắp ngọt và sườn mềm cho bát canh thanh nhẹ.'] as $key=>$intro):
$r=query('SELECT * FROM recipes WHERE id=?',$key)->fetch();?>
<section style="--pic:url(<?=e($r['image'])?>)" <?=$key===8?'':'hidden'?>>
<strong><?=icon('spark')?> MÓN NGON HÔM NAY</strong>
<h1><?=e($r['title'])?></h1><p><?=$intro?></p><?php meta($r)?>
<a class="btn" href="?p=detail&id=<?=$key?>">Xem công thức <?=icon('arrow')?></a>
</section><?php endforeach?>
<div class="controls"><button aria-label="Món trước" onclick="slide(-1)">‹</button><button aria-label="Món sau" onclick="slide(1)">›</button></div>
</div>
<script>
let current=0;
function slide(delta){
 const slides=document.querySelectorAll('.hero section');
 current=(current+delta+slides.length)%slides.length;
 slides.forEach((s,i)=>s.hidden=i!==current);
}
</script>
<?php endif;
$heading=match($page){'saved'=>'Món yêu thích','mine'=>'Món của tôi',default=>$q!==''?'Kết quả tìm kiếm':'Khám phá công thức'};
?>
<h2 id="list"><?=$heading?></h2>
<div class="filters"><?php foreach(array_merge([''],$categories) as $c):?>
<a class="<?=$cat===$c?'chosen':''?>" href="?<?=e(http_build_query(['p'=>$page,'cat'=>$c,'q'=>$q]))?>#list"><?=e($c?:'Tất cả')?></a>
<?php endforeach?></div>
<div class="grid">
<?php $count=0;
foreach(query("$select ORDER BY r.id DESC",$uid) as $r):
if(($page==='saved'&&!$r['liked'])||($page==='mine'&&$r['owner']!==$uid)||($cat&&$cat!==$r['category'])||!str_contains(fold($r['title'].' '.$r['ingredients']),fold($q)))continue;
$count++;?>
<div class="card"><a href="?p=detail&id=<?=$r['id']?>">
<img loading="lazy" src="<?=e($r['image'])?>" alt="<?=e($r['title'])?>">
<div class="info"><b><?=e($r['category'])?></b><h3><?=e($r['title'])?></h3><?php meta($r)?></div></a>
<?php saveButton($r)?></div>
<?php endforeach?></div>
<?php if(!$count):?><p>Chưa có món phù hợp. <a href="./">Xem tất cả công thức</a></p><?php endif;endif?>
</main></body></html>
