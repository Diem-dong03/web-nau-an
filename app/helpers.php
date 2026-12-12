<?php
declare(strict_types=1);

function go($url='./'){header("Location: $url",true,303);exit;}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function field($k){return trim((string)($_POST[$k]??''));}
function check($ok,$msg){if(!$ok) throw new DomainException($msg);}
function csrf(){global $token;echo "<input type=hidden name=token value='$token'>";}

function fold($text){
    return str_replace('đ','d',preg_replace(['/[áàảãạăắằẳẵặâấầẩẫậ]/u','/[éèẻẽẹêếềểễệ]/u','/[íìỉĩị]/u','/[óòỏõọôốồổỗộơớờởỡợ]/u','/[úùủũụưứừửữự]/u','/[ýỳỷỹỵ]/u'],['a','e','i','o','u','y'],mb_strtolower($text)));
}
