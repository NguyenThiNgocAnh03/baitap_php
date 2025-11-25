<!-- Viết chương trình cho phép người dùng nhập mã quốc gia (key)
viết liền không dấu từ URL và hiển thị tên đầy đủ của quốc gia đó. -->
<?php
$countries = [
    "vietnam"   => "Cộng hòa Xã hội Chủ nghĩa Việt Nam",
    "thailan"   => "Vương quốc Thái Lan",
    "singapore" => "Cộng hòa Singapore",
    "nhatban"   => "Nhật Bản",
    "hanquoc"   => "Hàn Quốc",
    "lao"       => "Cộng hòa Dân chủ Nhân dân Lào",
    "philippines" => "Cộng hòa Philippines",
    "my"        => "Hợp chúng quốc Hoa Kỳ",
    "anh"       => "Vương quốc Anh",
];

$country = $_GET['country'] ?? "";
$country = strtolower(trim($country));

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Tra cứu quốc gia</title>
</head>

<body>

    <h2>Kết quả tra cứu:</h2>

    <?php
    if ($country === "") {
        echo "<p>Vui lòng nhập lại</p>";
    } else {
        // Kiểm tra tồn tại
        if (array_key_exists($country, $countries)) {
            echo "<p><strong>Tên quốc gia:</strong> " . $countries[$country] . "</p>";
        } else {
            echo "<p style='color:red;'>Không tìm thấy quốc gia với mã này.</p>";
        }
    }
    ?>

</body>

</html>