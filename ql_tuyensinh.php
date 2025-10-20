<?php
session_start();
include 'connect_db.php'; // ✅ vì connect_db.php nằm trong cùng thư mục admin

// Kiểm tra đăng nhập & quyền admin
if (!isset($_SESSION['username']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Xóa thí sinh nếu có yêu cầu
if (isset($_GET['delete_id'])) {
  $id = $_GET['delete_id'];
  mysqli_query($conn, "DELETE FROM tuyensinh WHERE id = '$id'");
  header("Location: ql_tuyensinh.php?deleted=1");
  exit();
}

// Lấy dữ liệu thí sinh
$sql = "SELECT * FROM tuyensinh ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý thí sinh đăng ký</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Thanh tiêu đề -->
  <div class="bg-primary text-white text-center py-3 mb-4">
    <h3 class="fw-bold">QUẢN LÝ DANH SÁCH THÍ SINH ĐĂNG KÝ</h3>
  </div>

  <div class="container mb-5">

    <!-- Nút quay lại dashboard -->
    <div class="mb-3">
      <a href="dashboard.php" class="btn btn-secondary">&larr; Quay lại Bảng điều khiển</a>
    </div>

    <!-- Thông báo xóa -->
    <?php if (isset($_GET['deleted'])): ?>
      <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
        ✅ Thí sinh đã được xóa thành công!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Bảng danh sách -->
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-primary text-center">
            <tr>
              <th>ID</th>
              <th>Họ và tên</th>
              <th>Ngày sinh</th>
              <th>Giới tính</th>
              <th>Email</th>
              <th>Số điện thoại</th>
              <th>Địa chỉ</th>
              <th>Ngành học</th>
              <th>Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td class="text-center"><?= $row['id'] ?></td>
                  <td><?= htmlspecialchars($row['hoten']) ?></td>
                  <td class="text-center"><?= $row['ngaysinh'] ?></td>
                  <td class="text-center"><?= $row['gioitinh'] ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><?= htmlspecialchars($row['sdt']) ?></td>
                  <td><?= htmlspecialchars($row['diachi']) ?></td>
                  <td><?= htmlspecialchars($row['nganh']) ?></td>
                  <td class="text-center">
                    <a href="?delete_id=<?= $row['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Bạn có chắc muốn xóa thí sinh này?');">
                       Xóa
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="9" class="text-center text-muted">Chưa có thí sinh nào đăng ký.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <footer class="text-center mt-4 py-3 bg-dark text-white">
    © 2025 - Quản trị hệ thống tuyển sinh FBU
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    setTimeout(() => {
      const alert = document.querySelector('.alert');
      if (alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
      }
    }, 4000);
  </script>

</body>
</html>
