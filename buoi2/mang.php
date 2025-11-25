<?php
$array = [];
$array[] = "Hello";
$array[] = 99;
// echo"<pre>; pre để giữ format 
// // print_r($array);
// // var_dump($array);
// // echo "</pre>";
for ($i = 0; $i < count($array); $i++) {
    echo "$array[$i]<br>";
}
