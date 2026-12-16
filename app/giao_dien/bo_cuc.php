<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bếp Nhà · Chia sẻ công thức nấu ăn</title><link rel="stylesheet" href="giao_dien.css"></head>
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
require __DIR__.'/'.$view.'.php';
?>
</main></body></html>
