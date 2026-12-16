<?php
declare(strict_types=1);

function authenticate(PDO $db, string $page, string $action): void
{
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
}
