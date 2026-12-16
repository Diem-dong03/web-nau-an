<form method="post" class="panel wide" enctype="multipart/form-data">
    <?php csrf() ?>
    <h1>Chia sẻ công thức</h1>
    <?php
    $anhBatBuoc = true;
    require __DIR__.'/bieu_mau.php';
    ?>
    <button class="btn">Lưu công thức</button>
</form>
