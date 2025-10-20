<?php
session_start();

// Kiểm tra đăng nhập và quyền admin
if (!isset($_SESSION['username']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bảng điều khiển - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container py-5">
    <div class="text-center mb-4">
      <h2 class="text-primary fw-bold">Xin chào, <?= htmlspecialchars($_SESSION['full_name']) ?></h2>
      <p class="lead">Chào mừng bạn đến trang quản trị hệ thống tuyển sinh!</p>
    </div>

    <div class="d-flex justify-content-center mb-4 gap-3">
      <a href="ql_tuyensinh.php" class="btn btn-outline-primary btn-lg">
        <i class="bi bi-people"></i> Quản lý thí sinh đăng ký
      </a>
      <a href="logout.php" class="btn btn-danger btn-lg">
        <i class="bi bi-box-arrow-right"></i> Đăng xuất
      </a>
    </div>

    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body text-center">
        <h4 class="text-secondary">Trang quản trị FBU - Admin Dashboard</h4>
        <p class="mt-2">Tại đây bạn có thể theo dõi danh sách thí sinh, thống kê tuyển sinh và nhiều chức năng khác.</p>
      </div>
    </div>
  </div>

  <footer class="text-center py-3 bg-dark text-white mt-5">
    © 2025 - Hệ thống quản trị tuyển sinh FBU
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
