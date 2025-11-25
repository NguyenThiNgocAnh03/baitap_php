<?php
$so = $_GET["so"] ?? -1;
$array = [];
for ($i = 0; $i <= $so; $i++) {
    if ($i % 2 == 0) {
        $array[] = $i;
    }
}
var_dump($array);
