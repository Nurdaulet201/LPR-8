<?php

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $cols = abs((int)$_POST['cols']);
    $rows = abs((int)$_POST['rows']);
    $color = trim(strip_tags($_POST['color']));
}

$cols = ($cols) ? $cols : 10;
$rows = ($rows) ? $rows : 10;
$color = ($color) ? $color : '#ccc';

?>

<form action="<?= $_SERVER['REQUEST_URI'] ?>" method="POST">

Колонки:
<input type="text" name="cols" value="<?= $cols ?>">

Строки:
<input type="text" name="rows" value="<?= $rows ?>">

Цвет:
<input type="text" name="color" value="<?= $color ?>">

<input type="submit" value="Построить">

</form>

<br>

<?php drawTable($cols, $rows, $color); ?>