<?php
session_start();
$style = "
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
<link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css' rel='stylesheet'>
<style>
  body {
    display: flex;
    margin: 0;
    font-family: 'Segoe UI', Roboto, sans-serif;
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
</style>
";

	


$top = "<div class='sidebar'>
    <h3 align='center'>Quản trị nội dung</h3>";

if (isset($_SESSION['user'])) {
    $level = $_SESSION['user']['level'];

    if ($level == 2) {
        // Hiển thị chỉ Đơn hàng, Tin tức và Đăng xuất
        $top .= "
              <a href='../quanlydonhang/AD-DS DONHANG.php'><i class='bi bi-bag-check me-2'></i>Đơn hàng</a>
      <a href='../quanlytintuc/news_management.php'><i class='bi bi-newspaper me-2'></i>Tin tức</a>
      <a href='../../dangnhap/logout.php' class='logout'><i class='bi bi-box-arrow-right me-2'></i>Đăng xuất</a>";
    } else {
        // Hiển thị tất cả
        $top .= "
        <a href='../quanlysanpham/quanlysanpham.php'><i class='bi bi-box-seam me-2'></i>Sản phẩm</a>
      <a href='../qlnhacungcap/nhacungcap.php'><i class='bi bi-truck me-2'></i>Nhà cung cấp</a>
      <a href='../qlnhaphang/ad- nhaphang.php'><i class='bi bi-arrow-down-square me-2'></i>Kho hàng</a>
      <a href='../qlhangsanpham/ad-hangsanpham.php'><i class='bi bi-tags me-2'></i>Thương hiệu</a>
      <a href='../quanlydanhmuc/danhsach.php'><i class='bi bi-folder me-2'></i>Danh mục</a>
      <a href='../quanlytkkh/quanlytk.php'><i class='bi bi-people me-2'></i>Tài khoản</a>
      <a href='../quanlytkkh/quanlykh.php'><i class='bi bi-people me-2'></i>Khách hàng</a>
      <a href='../quanlydonhang/AD-DS DONHANG.php'><i class='bi bi-bag-check me-2'></i>Đơn hàng</a>
      <a href='../quanlydonhang/qlhoadon.php'><i class='bi bi-bag-check me-2'></i>Hóa đơn</a>
      
      <a href='../../dangnhap/logout.php' class='logout'><i class='bi bi-box-arrow-right me-2'></i>Đăng xuất</a>";
    }
} else {
    // Nếu không có session user, chỉ hiển thị đăng xuất
    $top .= "
    <a href='../../dangnhap/logout.php'>Đăng xuất</a>";
}

$top .= "</div>
    <div class='main-content'>";


	$bot="</div>
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js'></script>";









?>