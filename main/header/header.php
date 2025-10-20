
<?php

// header.php
?>
<link rel="stylesheet" href="assets/css/gioithieu.css">
<header class="bg-primary text-white">
  <div class="container py-4 text-center">
    <h1 class="fw-bold">HỆ THỐNG THÔNG TIN TUYỂN SINH ĐẠI HỌC</h1>
    <p class="lead">Trường Đại học Tài chính & Ngân hàng Hà Nội</p>
  </div>
   <!-- Thanh menu -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">Trang chủ</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="gioithieu.php">Giới thiệu</a></li>
          <li class="nav-item"><a class="nav-link" href="dangky.php">Đăng ký tuyển sinh</a></li>
          <li class="nav-item"><a class="nav-link" href="tracuu.php">Tra cứu hồ sơ</a></li>
          <li class="nav-item"><a class="nav-link" href="lienhe.php">Liên hệ</a></li>

          <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <!-- Khi admin đã đăng nhập -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="adminMenu" role="button" data-bs-toggle="dropdown">
                Xin chào, <?= htmlspecialchars($_SESSION['username']) ?>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="admin/dashboard.php">Quản lý hồ sơ</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="admin/logout.php">Đăng xuất</a></li>
              </ul>
            </li>

          <?php else: ?>
            <!-- Khi chưa đăng nhập -->
            <li class="nav-item">
              <a class="nav-link text-warning" href="admin/login.php">Đăng nhập</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>