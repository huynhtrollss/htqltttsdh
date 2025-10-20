<?php
// index.php
// Trang chính của hệ thống tuyển sinh

// Có thể khởi tạo session ở đây nếu cần
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Hệ thống thông tin tuyển sinh</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="../../assets/css/gioithieu.css">
</head>
<body>

  <?php include 'main/header/header.php'; ?>

  <main class="container my-4">
    <?php include 'main/body/body.php'; ?>
  </main>

  <?php include 'main/footer/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>