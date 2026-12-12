<?php $v=fn($k)=>e($_POST[$k]??$item[$k]??'');?>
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
