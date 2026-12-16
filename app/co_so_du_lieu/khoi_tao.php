<?php
declare(strict_types=1);

// Chỉ tạo bảng và nạp món mẫu khi cơ sở dữ liệu chưa khởi tạo.
if (!$db->query('PRAGMA user_version')->fetchColumn()){
    $db->exec('BEGIN IMMEDIATE;
    CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY,name TEXT,email TEXT UNIQUE,password TEXT);
    CREATE TABLE IF NOT EXISTS recipes(id INTEGER PRIMARY KEY AUTOINCREMENT,owner INTEGER REFERENCES users,title TEXT,category TEXT,minutes INTEGER,servings INTEGER,ingredients TEXT,steps TEXT,image TEXT,source TEXT);
    CREATE TABLE IF NOT EXISTS saved(uid INTEGER REFERENCES users,rid INTEGER REFERENCES recipes ON DELETE CASCADE, PRIMARY KEY(uid,rid));');
    if (!$db->query('PRAGMA user_version')->fetchColumn()){
        foreach(require __DIR__.'/du_lieu_mau.php' as [$pic,$title,$cat,$time,$people,$path,$ingredients,$steps]){
            query('INSERT INTO recipes(title,category,minutes,servings,ingredients,steps,image,source) VALUES(?,?,?,?,?,?,?,?)',
                $title,$cat,$time,$people,str_replace('|',"\n",$ingredients),str_replace('|',"\n",$steps),
                "img/$pic.jpg","https://github.com/Anduin2017/HowToCook/tree/master/dishes/$path");
        }
    }
    $db->exec('PRAGMA user_version=1; COMMIT');
}
