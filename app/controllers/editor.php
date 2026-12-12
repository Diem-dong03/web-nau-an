<?php
declare(strict_types=1);

function recipeImage(string $previous): string
{
    $image = $previous;
    if(($_FILES['photo']['error']??4)!==4){
        $file=$_FILES['photo'];
        check(!$file['error']&&$file['size']<=2097152,'Ảnh tối đa 2 MB.');
        $info=@getimagesize($file['tmp_name']);
        check($info&&in_array($info['mime'],['image/jpeg','image/png','image/webp']),'Chọn ảnh JPG, PNG hoặc WebP.');
        $image='data:'.$info['mime'].';base64,'.base64_encode(file_get_contents($file['tmp_name']));
    }
    check($image!=='','Hãy chọn ảnh món ăn.');
    return $image;
}

function saveRecipe(PDO $db, int $uid, int $id, ?array $item, array $categories, string $action): void
{
    if($action==='delete' && $id){
        query('DELETE FROM recipes WHERE id=? AND owner=?',$id,$uid);go('?p=mine');
    }
    $title=field('title');$category=field('category');
    $minutes=(int)field('minutes');$servings=(int)field('servings');
    $ingredients=field('ingredients');$steps=field('steps');
    check($title!==''&&mb_strlen($title)<=100&&in_array($category,$categories)&&$minutes>0&&$minutes<=1440&&$servings>0&&$servings<=100&&$ingredients!==''&&$steps!=='','Vui lòng điền đủ thông tin hợp lệ.');
    $image = recipeImage($item['image'] ?? '');
    $args=[$title,$category,$minutes,$servings,$ingredients,$steps,$image,$uid];
    if($id){
        $args[]=$id;
        query('UPDATE recipes SET title=?,category=?,minutes=?,servings=?,ingredients=?,steps=?,image=? WHERE owner=? AND id=?',...$args);
    }else{
        query('INSERT INTO recipes(title,category,minutes,servings,ingredients,steps,image,owner) VALUES(?,?,?,?,?,?,?,?)',...$args);
        $id=$db->lastInsertId();
    }
    go("?p=detail&id=$id");
}
