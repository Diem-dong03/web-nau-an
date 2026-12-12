<?php
declare(strict_types=1);

if (!is_dir("$dir/sessions")) mkdir("$dir/sessions",0700,true);
session_save_path("$dir/sessions");
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
$token = $_SESSION['token'] ??= bin2hex(random_bytes(32));
$uid = $_SESSION['uid'] ?? 0;
