<?php

$size = ini_get('post_max_size');

$unit = strtoupper(substr($size, -1));
$number = (int)$size;

switch($unit){
    case 'G':
        $number *= 1024;
    case 'M':
        $number *= 1024;
    case 'K':
        $number *= 1024;
}

$size = $number;

?>

<h3>Адрес</h3>
<p>123456 Москва, Малый Американский переулок 21</p>

<form action="" method="post">
<input name="subject" type="text">
<br><br>
<textarea name="body"></textarea>
<br><br>
<input type="submit" value="Отправить">
</form>

<p>Максимальный размер: <?= $size ?> байт</p>