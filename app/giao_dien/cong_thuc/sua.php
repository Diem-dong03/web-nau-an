<form method="post" class="panel wide" enctype="multipart/form-data">
    <?php csrf() ?>
    <h1>Sửa công thức</h1>
    <?php
    $anhBatBuoc = false;
    require __DIR__.'/bieu_mau.php';
    ?>
    <button class="btn">Lưu công thức</button>
    <button class="error" name="action" value="delete" formnovalidate
            onclick="return confirm('Xóa công thức này?')">Xóa món</button>
</form>
