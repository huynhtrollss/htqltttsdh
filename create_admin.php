<?php
// Kết nối CSDL
$host = "localhost";
$user = "root";
$password = "";
$database = "hoclaivui";

$con = mysqli_connect($host, $user, $password, $database);
$con->set_charset('utf8');

if (mysqli_connect_errno()) {
    die("❌ Kết nối thất bại: " . mysqli_connect_error());
}

// ========== THÔNG TIN TÀI KHOẢN ADMIN ==========
$username = "admin";
$plain_password = "admin123"; // bạn có thể đổi ở đây
$full_name = "Quản trị viên";
$role = "admin";

// Mã hóa mật khẩu
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

// Kiểm tra xem admin đã tồn tại chưa
$check_sql = "SELECT * FROM users WHERE username = ?";
$stmt = mysqli_prepare($con, $check_sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    // Cập nhật mật khẩu nếu tài khoản đã tồn tại
    $update_sql = "UPDATE users SET password=?, full_name=?, role=? WHERE username=?";
    $stmt2 = mysqli_prepare($con, $update_sql);
    mysqli_stmt_bind_param($stmt2, "ssss", $hashed_password, $full_name, $role, $username);
    mysqli_stmt_execute($stmt2);
    echo "<h3 style='color:green;text-align:center;'>✅ Đã cập nhật tài khoản admin thành công!</h3>";
} else {
    // Tạo tài khoản mới nếu chưa có
    $insert_sql = "INSERT INTO users (username, password, full_name, role) VALUES (?,?,?,?)";
    $stmt3 = mysqli_prepare($con, $insert_sql);
    mysqli_stmt_bind_param($stmt3, "ssss", $username, $hashed_password, $full_name, $role);
    mysqli_stmt_execute($stmt3);
    echo "<h3 style='color:green;text-align:center;'>✅ Đã tạo tài khoản admin mới thành công!</h3>";
}

echo "<p style='text-align:center;'>Tài khoản: <b>admin</b> | Mật khẩu: <b>$plain_password</b></p>";
echo "<p style='text-align:center;'><a href='login.php'>➡️ Đăng nhập ngay</a></p>";

mysqli_close($con);
?>