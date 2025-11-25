<!-- Viết chương trình in ra bảng cửu chương của một số n nhận từ URL. -->

<?php
if (isset($_GET['n'])) {
    $n = intval($_GET['n']);
    echo "<h2>Bảng cửu chương của $n</h2>";
    for ($i = 1; $i <= 10; $i++) {
        $result = $n * $i;
        echo "<tr><td>$n x $i</td><td>=</td><td>$result</td></tr>";
        echo "<br>";
    }
    echo "</table>";
} else {
    echo "Vui lòng nhập lại.";
}
