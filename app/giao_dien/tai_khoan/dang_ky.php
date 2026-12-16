<form class="panel" method="post">
    <?php csrf() ?>
    <h1>Tạo tài khoản</h1>
    <label>Tên hiển thị
        <input name="name" maxlength="50" required value="<?=e(field('name'))?>">
    </label>
    <label>Email
        <input name="email" type="email" required value="<?=e(field('email'))?>">
    </label>
    <label>Mật khẩu
        <input name="password" type="password" required minlength="8" placeholder="Ít nhất 8 ký tự" autocomplete="new-password">
    </label>
    <button class="btn">Đăng ký</button>
    <a href="?p=login">Đã có tài khoản? Đăng nhập</a>
</form>
