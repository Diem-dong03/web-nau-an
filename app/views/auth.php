<?php $reg=$page==='register';?>
<form class="panel" method="post"><?php csrf()?>
<h1><?=$reg?'Tạo tài khoản':'Đăng nhập'?></h1>
<?php if($reg):?><label>Tên hiển thị<input name="name" maxlength="50" required value="<?=e(field('name'))?>"></label><?php endif?>
<label>Email<input name="email" type="email" required value="<?=e(field('email'))?>"></label>
<label>Mật khẩu<input name="password" type="password" required <?=$reg?'minlength="8" placeholder="Ít nhất 8 ký tự"':''?>></label>
<button class="btn"><?=$reg?'Đăng ký':'Đăng nhập'?></button>
<a href="?p=<?=$reg?'login':'register'?>"><?=$reg?'Đã có tài khoản? Đăng nhập':'Chưa có tài khoản? Đăng ký'?></a></form>
