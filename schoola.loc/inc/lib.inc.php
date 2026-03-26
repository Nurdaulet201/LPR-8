<?php

function drawMenu($menu, $vertical = true) {
    $style = "";

    if (!$vertical) {
        $style = " style='display:flex; list-style:none; gap:20px;'";
    }

    echo "<ul{$style}>";

    foreach ($menu as $item) {
        echo "<li><a href='{$item['href']}'>{$item['link']}</a></li>";
    }

    echo "</ul>";
}

function drawTable($cols = 10, $rows = 10, $color = '#ccc') {

    echo "<table border='1' style='border-collapse: collapse;'>";

    for ($tr = 1; $tr <= $rows; $tr++) {
        echo "<tr>";

        for ($td = 1; $td <= $cols; $td++) {

            if ($tr == 1 || $td == 1) {
                echo "<th style='background: {$color}; padding:10px; text-align:center;'>";
                echo $tr * $td;
                echo "</th>";
            } else {
                echo "<td style='padding:10px; text-align:center;'>";
                echo $tr * $td;
                echo "</td>";
            }

        }

        echo "</tr>";
    }

    echo "</table>";
}

?>