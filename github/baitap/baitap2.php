<?php
$nam = $_GET['nam'];
$thang = $_GET['thang'];

echo "<p>Bạn đã nhập: Tháng $thang năm $nam</p>";
if (($nam % 4 == 0 && $nam % 100 != 0) || ($nam % 400 == 0)) {
    $nam_nhuan = true;
} else {
    $nam_nhuan = false;
}
if ($thang == 1 || $thang == 3 || $thang == 5 || $thang == 7 || $thang == 8 || $thang == 10 || $thang == 12) {
    $songay = 31;
} elseif ($thang == 4 || $thang == 6 || $thang == 9 || $thang == 11) {
    $songay = 30;
} elseif ($thang == 2) {
    if ($nam_nhuan) {
        $songay = 29;
    } else {
        $songay = 28;
    }
} else {
    $songay = "Tháng không hợp lệ!";
}

echo "<p>Tháng $thang năm $nam có $songay ngày</p>";
