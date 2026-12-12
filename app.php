<?php
declare(strict_types=1);
$dir = __DIR__."/data";
if (!is_dir("$dir/sessions")) mkdir("$dir/sessions",0700,true);
session_save_path("$dir/sessions");
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
$token = $_SESSION['token'] ??= bin2hex(random_bytes(32));
$uid = $_SESSION['uid'] ?? 0;
$db = new PDO("sqlite:$dir/bep.sqlite",null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function query($sql,...$args){
    global $db;
    $stmt=$db->prepare($sql);
    $stmt->execute($args);
    return $stmt;
}
$db->exec('PRAGMA foreign_keys=ON; PRAGMA busy_timeout=5000');
if (!$db->query('PRAGMA user_version')->fetchColumn()){
    $db->exec('BEGIN IMMEDIATE;
    CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY,name TEXT,email TEXT UNIQUE,password TEXT);
    CREATE TABLE IF NOT EXISTS recipes(id INTEGER PRIMARY KEY AUTOINCREMENT,owner INTEGER REFERENCES users,title TEXT,category TEXT,minutes INTEGER,servings INTEGER,ingredients TEXT,steps TEXT,image TEXT,source TEXT);
    CREATE TABLE IF NOT EXISTS saved(uid INTEGER REFERENCES users,rid INTEGER REFERENCES recipes ON DELETE CASCADE, PRIMARY KEY(uid,rid));');
    if (!$db->query('PRAGMA user_version')->fetchColumn()){
        foreach(require __DIR__.'/recipes.php' as [$pic,$title,$cat,$time,$people,$path,$ingredients,$steps]){
            query('INSERT INTO recipes(title,category,minutes,servings,ingredients,steps,image,source) VALUES(?,?,?,?,?,?,?,?)',
                $title,$cat,$time,$people,str_replace('|',"\n",$ingredients),str_replace('|',"\n",$steps),
                "img/$pic.jpg","https://github.com/Anduin2017/HowToCook/tree/master/dishes/$path");
        }
    }
    $db->exec('PRAGMA user_version=1; COMMIT');
}
function go($url='./'){header("Location: $url",true,303);exit;}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function field($k){return trim((string)($_POST[$k]??''));}
function check($ok,$msg){if(!$ok) throw new DomainException($msg);}
function csrf(){global $token;echo "<input type=hidden name=token value='$token'>";}
$categories=['Món mặn','Hải sản','Rau củ','Mì & cơm','Món canh','Tráng miệng','Khác'];
$page=(string)($_GET['p']??'home');
$id=(int)($_GET['id']??0);
$user=query('SELECT name FROM users WHERE id=?',$uid)->fetchColumn();
if(!$user && $user!== '0') $uid=0;
if(!$uid && in_array($page,['edit','mine','saved'])) go('?p=login');
$select="SELECT r.*,coalesce(u.name,'Bếp Nhà') author, s.uid liked FROM recipes r LEFT JOIN users u ON u.id=r.owner LEFT JOIN saved s ON s.rid=r.id AND s.uid=?";
$item=$id?query("$select WHERE r.id=?",$uid,$id)->fetch():null;
if(($page==='detail'&&!$item)||($page==='edit'&&$id&&(!$item||$item['owner']!==$uid))){
    http_response_code(404);exit('Không tìm thấy công thức.');
}
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!hash_equals($token,field('token'))){http_response_code(403);exit('Phiên hết hạn. Vui lòng tải lại trang.');}
    try{
        $action=field('action');
        if($action==='logout'){
            $_SESSION=[];session_destroy();go();
        }
        if(in_array($page,['login','register'])){
            $email=strtolower(field('email'));
            $password=(string)($_POST['password']??'');
            $account=query('SELECT * FROM users WHERE email=?',$email)->fetch();
            if($page==='register'){
                $name=field('name');
                check($name!=='' && mb_strlen($name)<=50 && filter_var($email,FILTER_VALIDATE_EMAIL),'Kiểm tra tên và email.');
                check(strlen($password)>=8 && strlen($password)<=72,'Mật khẩu cần từ 8 đến 72 byte.');
                check(!$account,'Email này đã đăng ký.');
                $insert=query('INSERT OR IGNORE INTO users(name,email,password) VALUES(?,?,?)',$name,$email,password_hash($password,PASSWORD_DEFAULT));
                check($insert->rowCount(),'Email này đã đăng ký.');
                $account=['id'=>(int)$db->lastInsertId()];
            }else{
                check($account && password_verify($password,$account['password']),'Email hoặc mật khẩu chưa đúng.');
            }
            session_regenerate_id(true);
            $_SESSION=['uid'=>$account['id']];
            go();
        }
        if(!$uid) go('?p=login');
        if($action==='toggle' && $item){
            if($item['liked']) query('DELETE FROM saved WHERE uid=? AND rid=?',$uid,$id);
            else query('INSERT OR IGNORE INTO saved VALUES(?,?)',$uid,$id);
            go('?'.http_build_query(array_diff_key($_GET,['id'=>1])+($page==='detail'?['id'=>$id]:[])).($page==='home'?'#list':''));
        }
        if($page==='edit'){
            if($action==='delete' && $id){
                query('DELETE FROM recipes WHERE id=? AND owner=?',$id,$uid);go('?p=mine');
            }
            $title=field('title');$category=field('category');
            $minutes=(int)field('minutes');$servings=(int)field('servings');
            $ingredients=field('ingredients');$steps=field('steps');
            check($title!==''&&mb_strlen($title)<=100&&in_array($category,$categories)&&$minutes>0&&$minutes<=1440&&$servings>0&&$servings<=100&&$ingredients!==''&&$steps!=='','Vui lòng điền đủ thông tin hợp lệ.');
            $image=$item['image']??'';
            if(($_FILES['photo']['error']??4)!==4){
                $file=$_FILES['photo'];
                check(!$file['error']&&$file['size']<=2097152,'Ảnh tối đa 2 MB.');
                $info=@getimagesize($file['tmp_name']);
                check($info&&in_array($info['mime'],['image/jpeg','image/png','image/webp']),'Chọn ảnh JPG, PNG hoặc WebP.');
                $image='data:'.$info['mime'].';base64,'.base64_encode(file_get_contents($file['tmp_name']));
            }
            check($image!=='','Hãy chọn ảnh món ăn.');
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
    }catch(DomainException $ex){$error=$ex->getMessage();}
}
function fold($text){
    return str_replace('đ','d',preg_replace(['/[áàảãạăắằẳẵặâấầẩẫậ]/u','/[éèẻẽẹêếềểễệ]/u','/[íìỉĩị]/u','/[óòỏõọôốồổỗộơớờởỡợ]/u','/[úùủũụưứừửữự]/u','/[ýỳỷỹỵ]/u'],['a','e','i','o','u','y'],mb_strtolower($text)));
}
