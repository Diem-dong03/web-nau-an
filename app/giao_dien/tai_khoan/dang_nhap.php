<form class="panel" method="post">
    <?php csrf() ?>
    <h1>Đăng nhập</h1>
    <label>Email
        <input name="email" type="email" required value="<?=e(field('email'))?>">
    </label>
    <label>Mật khẩu
        <input name="password" type="password" required autocomplete="current-password">
    </label>
    <button class="btn">Đăng nhập</button>
    <a href="?p=register">Chưa có tài khoản? Đăng ký</a>
</form>
