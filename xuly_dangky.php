<?php
include 'connect_db.php';

// Lấy dữ liệu từ form
$hoten = $_POST['hoten'];
$ngaysinh = $_POST['ngaysinh'];
$gioitinh = $_POST['gioitinh'];
$email = $_POST['email'];
$sdt = $_POST['sdt'];
$diachi = isset($_POST['diachi']) ? $_POST['diachi'] : '';
$nganh = $_POST['nganh'];

// Lưu vào CSDL
$sql = "INSERT INTO tuyensinh (hoten, ngaysinh, gioitinh, email, sdt, diachi, nganh)
        VALUES ('$hoten', '$ngaysinh', '$gioitinh', '$email', '$sdt', '$diachi', '$nganh')";
if (mysqli_query($conn, $sql)) {
    header("Location: gioithieu.php?success=1");
    exit();
} else {
    header("Location: gioithieu.php?error=1");
    exit();
}
?>