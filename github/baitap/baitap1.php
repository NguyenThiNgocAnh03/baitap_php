<?php
$thang = $_GET['thang'];

echo "<p>Bạn đã nhập tháng: $thang</p>";

if ($thang >= 1 && $thang <= 3) {
    echo "<p>Quý I</p>";
} elseif ($thang >= 4 && $thang <= 6) {
    echo "<p>Quý II</p>";
} elseif ($thang >= 7 && $thang <= 9) {
    echo "<p>Quý III</p>";
} elseif ($thang >= 10 && $thang <= 12) {
    echo "<p>Quý IV</p>";
} else {
    echo "<p>Tháng không hợp lệ!</p>";
}
