<!-- Viết chương trình tạo ra một mảng các số nguyên từ 1 đến n (với n lấy từ URL).
  Tính tổng các số chẵn có trong mảng đó. -->
<?php
$n = isset($_GET['n']) ? (int)$_GET['n'] : 0;
if ($n > 0) {
  $numbers = range(1, $n);
  $sumEven = 0;
  foreach ($numbers as $number) {
    if ($number % 2 == 0) {
      $sumEven += $number;
    }
  }
  echo "<p>Mảng các số từ 1 đến $n: [" . implode(", ", $numbers) . "]</p>";
  echo "<p>Tổng các số chẵn trong mảng: $sumEven</p>";
} else {
  echo "<p>Vui lòng nhập lại.</p>";
}
