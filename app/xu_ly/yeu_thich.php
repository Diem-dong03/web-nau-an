<?php
declare(strict_types=1);

function toggleFavorite(int $uid, array $item, string $page): void
{
    $id = $item['id'];
    if($item['liked']) query('DELETE FROM saved WHERE uid=? AND rid=?',$uid,$id);
    else query('INSERT OR IGNORE INTO saved VALUES(?,?)',$uid,$id);
    go('?'.http_build_query(array_diff_key($_GET,['id'=>1])+($page==='detail'?['id'=>$id]:[])).($page==='home'?'#list':''));
}
