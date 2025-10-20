<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hoclaivui"; // hoặc tên database của bạn

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Kết nối CSDL thất bại: " . mysqli_connect_error());
}
?>