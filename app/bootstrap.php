<?php
declare(strict_types=1);

require __DIR__.'/session.php';
require __DIR__.'/database/connection.php';
require __DIR__.'/helpers.php';
require __DIR__.'/controllers/auth.php';
require __DIR__.'/controllers/editor.php';
require __DIR__.'/controllers/favorites.php';
require __DIR__.'/controllers/catalog.php';

$categories=['Món mặn','Hải sản','Rau củ','Mì & cơm','Món canh','Tráng miệng','Khác'];
$page=(string)($_GET['p']??'home');
$id=(int)($_GET['id']??0);
$q=trim((string)($_GET['q']??''));
$cat=(string)($_GET['cat']??'');

// Kiểm tra đăng nhập và quyền sở hữu trước khi xử lý biểu mẫu.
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
        authenticate($db, $page, $action);
        if (!$uid) go('?p=login');
        if ($action === 'toggle' && $item) toggleFavorite($uid, $item, $page);
        if ($page === 'edit') saveRecipe($db, $uid, $id, $item, $categories, $action);
    } catch (DomainException $ex) {
        $error = $ex->getMessage();
    }
}

$view = match ($page) {
    'login', 'register' => 'auth',
    'edit' => 'editor',
    'detail' => 'detail',
    default => 'catalog',
};

if ($view === 'catalog') {
    $featured = $page === 'home' && $q === '' && $cat === '' ? featuredRecipes() : [];
    $recipes = listRecipes($select, $uid, $page, $cat, $q);
}
