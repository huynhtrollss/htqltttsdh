<?php
include 'main/header/header.php';
?>
<title>Giới Thiệu FBU</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Tự động ẩn thông báo sau 5 giây -->
  <script>
    setTimeout(() => {
      const alert = document.querySelector('.alert');
      if (alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
      }
    }, 5000);
  </script>

<link rel="stylesheet" href="assets/css/style.css">
<main class="container py-5">
<?php if (isset($_GET['success'])): ?>
  <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
    <strong>🎉 Đăng ký thành công!</strong> Cảm ơn bạn đã đăng ký tuyển sinh tại FBU.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php elseif (isset($_GET['error'])): ?>
  <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
    <strong>❌ Lỗi!</strong> Hệ thống không thể lưu thông tin, vui lòng thử lại.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>
  <!-- Hero / Banner lớn -->
  <section class="hero-intro mb-5">
    <div class="text-center">
      <h1>Giới thiệu FBU</h1>
      <p class="lead">Trường Đại học Tài chính – Ngân hàng Hà Nội</p>
    </div>
  </section>

  <!-- Tóm tắt, sứ mệnh & tầm nhìn -->
  <section class="mb-5">
    <h2 class="section-title">Sứ mệnh & Tầm nhìn</h2>
    <p>
      FBU được hình thành với mục tiêu đào tạo nguồn nhân lực chất lượng cao về tài chính – ngân hàng, quản trị kinh doanh và kinh tế.  
      Tầm nhìn của chúng tôi là trở thành trường đại học hàng đầu trong lĩnh vực tài chính – ngân hàng tại Việt Nam và có vị thế trong khu vực.
    </p>
  </section>

  <!-- Các giá trị nổi bật -->
  <section class="mb-5">
    <h2 class="section-title text-center">Điểm mạnh của FBU</h2>
    <div class="row">
      <div class="col-md-4 value-item">
        <div class="icon"><i class="bi bi-journal-check"></i></div>
        <h5>Chương trình thực tế</h5>
        <p>Liên kết doanh nghiệp, dự án thực tế giúp sinh viên tiếp cận môi trường nghề nghiệp.</p>
      </div>
      <div class="col-md-4 value-item">
        <div class="icon"><i class="bi bi-people-fill"></i></div>
        <h5>Đội ngũ uy tín</h5>
        <p>Giảng viên có kinh nghiệm, hợp tác quốc tế, làm việc trong ngành.</p>
      </div>
      <div class="col-md-4 value-item">
        <div class="icon"><i class="bi bi-building"></i></div>
        <h5>Cơ sở vật chất hiện đại</h5>
        <p>Phòng máy, thư viện, phòng thực hành đạt chuẩn quốc tế.</p>
      </div>
    </div>
  </section>

  <!-- Thống kê nổi bật -->
  <section class="stats mb-5">
    <div class="row">
      <div class="col-md-3 stat-item">
        <h2>4500+</h2>
        <p>Chỉ tiêu mỗi năm</p>
      </div>
      <div class="col-md-3 stat-item">
        <h2>40%</h2>
        <p>Giảng viên có học hàm cao</p>
      </div>
      <div class="col-md-3 stat-item">
        <h2>92%</h2>
        <p>Tỉ lệ có việc làm sau tốt nghiệp</p>
      </div>
      <div class="col-md-3 stat-item">
        <h2>111.000 m²</h2>
        <p>Diện tích cơ sở vật chất</p>
      </div>
    </div>
  </section>

  <!-- Đội ngũ lãnh đạo & giảng viên -->
  <section class="mb-5">
    <h2 class="section-title text-center">Ban lãnh đạo & Giảng viên tiêu biểu</h2>
    <div class="row">
      <div class="col-md-3 mb-4">
        <div class="card team-member">
          <img src="assets/img/team1.jpg" alt="Thành viên">
          <div class="card-body text-center">
            <h5>PGS. Nguyễn A</h5>
            <p>Hiệu trưởng</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="card team-member">
          <img src="assets/img/team2.jpg" alt="Thành viên">
          <div class="card-body text-center">
            <h5>TS. Trần B</h5>
            <p>Phó hiệu trưởng</p>
          </div>
        </div>
      </div>
      <!-- Thêm thành viên nếu cần -->
    </div>
  </section>

  <!-- Hình ảnh cơ sở -->
  <section class="mb-5">
    <h2 class="section-title text-center">Cơ sở vật chất & Campus</h2>
    <div class="row g-3">
      <div class="col-md-4"><img src="assets/img/campus1.jpg" class="img-fluid rounded" alt=""></div>
      <div class="col-md-4"><img src="assets/img/campus2.jpg" class="img-fluid rounded" alt=""></div>
      <div class="col-md-4"><img src="assets/img/campus3.jpg" class="img-fluid rounded" alt=""></div>
    </div>
  </section>

  <!-- Liên hệ & bản đồ -->
  <section class="text-center mb-5">
    <h2 class="section-title">Liên hệ FBU</h2>
    <p>Địa chỉ: Xã Tiền Phong, H. Mê Linh, Hà Nội</p>
    <p>Email: tuyensinh@fbu.edu.vn | Điện thoại: 024 3793 1340</p>
    <div class="ratio ratio-16x9 mt-4">
      <iframe src="https://www.google.com/maps/embed?pb=..." style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
  </section>

</main>

<?php
include 'main/footer/footer.php';
?>
