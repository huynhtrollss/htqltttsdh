<?php
// Kết nối CSDL (nếu có)
include './connect_db.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng ký tuyển sinh</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Header -->
  <header class="bg-primary text-white text-center py-4">
    <h1 class="fw-bold">HỆ THỐNG TUYỂN SINH TRỰC TUYẾN</h1>
    <p class="lead mb-0">Trường Đại học Tài chính - Ngân hàng Hà Nội</p>
  </header>

  <!-- Nội dung chính -->
  <main class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-header bg-primary text-white text-center fs-4 fw-bold">
        Phiếu đăng ký tuyển sinh
      </div>
      <div class="card-body p-4">

        <form action="xuly_dangky.php" method="POST">

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Họ và tên</label>
              <input type="text" name="hoten" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Ngày sinh</label>
              <input type="date" name="ngaysinh" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Giới tính</label>
              <select name="gioitinh" class="form-select" required>
                <option value="">-- Chọn giới tính --</option>
                <option>Nam</option>
                <option>Nữ</option>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="example@gmail.com" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="sdt" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Địa chỉ thường trú</label>
            <input type="text" name="diachi" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Ngành học đăng ký</label>
            <select name="nganh" class="form-select" required>
              <option value="">-- Chọn ngành --</option>
              <option value="Ke toan">Kế toán</option>
              <option value="Tai chinh ngan hang">Tài chính - Ngân hàng</option>
              <option value="Quan tri kinh doanh">Quản trị kinh doanh</option>
              <option value="Cong nghe thong tin">Công nghệ thông tin</option>
            </select>
          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-success px-5 py-2">Gửi đăng ký</button>
            <button type="reset" class="btn btn-secondary px-4 py-2 ms-2">Nhập lại</button>
          </div>

        </form>
      </div>
    </div>
  </main>

  <!-- Footer -->
 <?php
include 'main/footer/footer.php';
?>


</body>
</html>
