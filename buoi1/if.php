<!DOCTYPE html>
<!-- <html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="post" action="">

        <label for="number">So:</label>
        <input type="number" id="number" name="number" value="<?php echo isset($_POST['number']) ? $_POST['number'] : ''; ?>">
        <input type="submit" value="Submit">
    </form> -->

<?php

$so = $_GET['so'];
echo "<p>Ban da nhap nam: $so</p>";
if ($so % 4 == 0 && $so % 100 != 0 ||  $so % 400 == 0) {
    echo "<p>So $so la so nhuan.</p>";
} else {
    echo "<p> $so khong phai la so nhuan.</p>";
}
?>


</body>

</html>
// if ($so % 2 == 0) {
// echo "<p>So $so la so chan.</p>";
// } else {
// echo "<p>So $so la so le.</p>";
// }