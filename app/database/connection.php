<?php
declare(strict_types=1);

$db = new PDO("sqlite:$dir/bep.sqlite",null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function query($sql,...$args){
    global $db;
    $stmt=$db->prepare($sql);
    $stmt->execute($args);
    return $stmt;
}
$db->exec('PRAGMA foreign_keys=ON; PRAGMA busy_timeout=5000');
require __DIR__.'/initialize.php';
