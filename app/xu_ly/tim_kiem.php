<?php
declare(strict_types=1);

// Lọc từng món theo trang, danh mục và từ khóa không dấu.
function listRecipes(string $select, int $uid, string $page, string $cat, string $q): Generator
{
    $needle = fold($q);
    foreach (query("$select ORDER BY r.id DESC", $uid) as $recipe) {
        if ($page === 'saved' && !$recipe['liked']) continue;
        if ($page === 'mine' && $recipe['owner'] !== $uid) continue;
        if ($cat !== '' && $cat !== $recipe['category']) continue;
        if (!str_contains(fold($recipe['title'].' '.$recipe['ingredients']), $needle)) continue;
        yield $recipe;
    }
}

function featuredRecipes(): array
{
    $featured = [];
    foreach ([8=>'Tôm ngọt săn chắc, quyện trong lớp sốt gừng hành thơm nồng, đậm đà đưa cơm.',7=>'Gà vàng giòn, sốt teriyaki mặn ngọt ăn cùng cơm nóng.',5=>'Bắp ngọt và sườn mềm cho bát canh thanh nhẹ.'] as $id => $description) {
        $recipe = query('SELECT * FROM recipes WHERE id=?', $id)->fetch();
        if ($recipe) $featured[] = [$recipe, $description];
    }
    return $featured;
}
