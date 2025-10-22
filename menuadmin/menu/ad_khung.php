<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Báo cáo thống kê</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      display: flex;
      margin: 0;
      font-family: "Segoe UI", Roboto, sans-serif;
      background-color: #f8f9fa;
    }

    .sidebar {
      width: 250px;
      height: 100vh;
      background-color: #2E6D2E;
      color: #fff;
      position: fixed;
      display: flex;
      flex-direction: column;
      box-shadow: 2px 0 8px rgba(0,0,0,0.1);
    }

    .sidebar h3 {
      text-align: center;
      padding: 20px 0;
      background-color: #276027;
      margin-bottom: 0;
      color: #ffc107;
      font-size: 1.2rem;
      letter-spacing: 0.5px;
    }

    .sidebar a {
      color: #f8f9fa;
      text-decoration: none;
      padding: 12px 20px;
      display: block;
      border-left: 4px solid transparent;
      transition: all 0.2s ease-in-out;
    }

    .sidebar a:hover {
      background-color: rgba(255,193,7,0.2);
      color: #ffc107;
      border-left: 4px solid #ffc107;
    }

    .logout {
      margin-top: auto;
      background-color: #245524;
      text-align: center;
    }

    .logout:hover {
      background-color: #dc3545;
      color: #fff !important;
    }

    .main-content {
      margin-left: 250px;
      padding: 30px;
      width: calc(100% - 250px);
    }

    .stat-card {
      border-left: 5px solid #ffc107;
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      padding: 20px;
      text-align: center;
      transition: 0.3s;
    }

    .stat-card:hover {
      transform: translateY(-3px);
    }

    .stat-card i {
      font-size: 2rem;
      color: #ffc107;
    }

    .chart-container {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      margin-top: 30px;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <h3>Quản Trị Nội Dung</h3>
    <a href="../quanlysanpham/quanlysanpham.php"><i class="bi bi-box-seam me-2"></i> Sản phẩm</a> 
    <a href="../qlnhacungcap/nhacungcap.php"><i class="bi bi-truck me-2"></i> Nhà cung cấp</a> 
    <a href="../quanlydonhang/AD-DS DONHANG.php"><i class="bi bi-bag-check me-2"></i> Đơn hàng</a> 
    <a href="../qlnhaphang/ad- nhaphang.php"><i class="bi bi-arrow-down-square me-2"></i> Nhập hàng</a> 
    <a href="../qlhangsanpham/ad-hangsanpham.php"><i class="bi bi-tags me-2"></i> Thương hiệu</a> 
    <a href="../quanlydanhmuc/danhsach.php"><i class="bi bi-folder me-2"></i> Danh mục</a> 
    <a href="../quanlytkkh/quanlytk.php"><i class="bi bi-people me-2"></i> Tài khoản</a> 
    <a href="../quanlytkkh/quanlykh.php"><i class="bi bi-people me-2"></i> Khách hàng</a> 
    <a href="../quanlytintuc/news_management.php"><i class="bi bi-newspaper me-2"></i> Tin tức</a> 
    <a href="../../dangnhap/logout.php" class="logout"><i class="bi bi-box-arrow-right me-2"></i> Đăng xuất</a>
  </div>

  <div class="main-content">
    <h4 class="fw-bold text-success mb-4">Báo cáo thống kê</h4>

    <!-- Ô thống kê nhanh -->
    <div class="row g-3">
      <div class="col-md-3">
        <div class="stat-card">
          <i class="bi bi-cash-stack"></i>
          <h6 class="mt-2">Doanh thu tháng</h6>
          <h5 class="text-success">45.200.000₫</h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card">
          <i class="bi bi-cart-check"></i>
          <h6 class="mt-2">Đơn hàng</h6>
          <h5 class="text-success">186</h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card">
          <i class="bi bi-person-plus"></i>
          <h6 class="mt-2">Khách hàng mới</h6>
          <h5 class="text-success">32</h5>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card">
          <i class="bi bi-box-seam"></i>
          <h6 class="mt-2">Sản phẩm tồn</h6>
          <h5 class="text-success">420</h5>
        </div>
      </div>
    </div>

    <!-- Biểu đồ -->
    <div class="chart-container mt-4">
      <h6 class="fw-bold text-success">Biểu đồ doanh thu 6 tháng gần nhất</h6>
      <canvas id="revenueChart" height="100"></canvas>
    </div>
  </div>

  <script>
    const ctx = document.getElementById('revenueChart');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9'],
        datasets: [{
          label: 'Doanh thu (triệu đồng)',
          data: [28, 35, 42, 38, 47, 45],
          backgroundColor: '#ffc107',
          borderRadius: 6
        }]
      },
      options: {
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: { beginAtZero: true }
        }
      }
    });
  </script>
</body>
</html>
