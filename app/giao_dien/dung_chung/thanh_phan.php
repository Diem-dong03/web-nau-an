<?php
function icon($key){
    $paths=[
    'chef'=>'M6 16V12a5 5 0 0 1 1-10 6 6 0 0 1 10 0 5 5 0 0 1 1 10v9H6v-5h12M10 12l-1-3m5 3 1-3',
    'clock'=>'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0M12 6v6l4 2',
    'people'=>'M15 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0M3 21a8 7 0 0 1 16 0M18 4q6 4 0 7m1 4q3 1 3 5',
    'heart'=>'M12 21 3 12C-3 4 7-1 12 6c5-7 15-2 9 6Z',
    'search'=>'M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0m-2 6 6 6',
    'arrow'=>'M3 12h18m-7-7 7 7-7 7',
    'plus'=>'M12 4v16M4 12h16',
    'spark'=>'M10 3Q10 12 2 13q8 1 8 9 1-8 8-9-7-1-8-10M19 1v7m-3-3h6'];
    return '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="'.$paths[$key].'"/></svg>';
}
function meta($r){echo '<div class="meta">'.icon('clock').$r['minutes'].' phút <i></i>'.icon('people').$r['servings'].' người</div>';}
function saveButton($r){
    $link=$_GET;$link['id']=$r['id'];?>
    <form method="post" class="save" action="?<?=e(http_build_query($link))?>"><?php csrf()?>
    <button type="submit" name="action" value="toggle" aria-label="<?=$r['liked']?'Bỏ yêu thích':'Lưu yêu thích'?>" class="<?=$r['liked']?'liked':''?>"><?=icon('heart')?></button></form>
<?php } ?>
