<?php
// LƯU Ý: đã loại bỏ CSS/JS từ site khác; chỉ dùng Bootstrap + FontAwesome + CSS nội tuyến để tránh xung đột.

$style = <<<'STYLE'
<meta property="og:type" content="website">
<!-- Bootstrap CSS (1 bản duy nhất) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome (icon) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
  /* Reset / bảo đảm không thừa hưởng CSS lạ */
  * { box-sizing: border-box; }

  body {
    font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    background: #f6f7fb;
    margin: 0;
  }

  /* NAVBAR */
  .navbar { background: #000; }
  .navbar .nav-link { color: #fff; }
  .navbar .nav-link:hover { color: #ffd9a6; }
  .navbar-brand img { height: 54px; object-fit: cover; border-radius: 8px; }

  /* Cart count bubble */
  .cart-count {
    position: absolute;
    top: 2px;
    right: -8px;
    background: #dc3545;
    color: #fff;
    font-size: 12px;
    padding: 2px 7px;
    border-radius: 999px;
  }

  /* Footer */
  footer { background: #111; color: #cfcfcf; padding: 48px 0; }
  footer h5 { color: #fff; }
  footer a { color: #dcdcdc; text-decoration: none; }
  footer a:hover { color: #fff; text-decoration: underline; }

  /* nhỏ gọn search input trên mobile */
  .header-search-input { min-width: 220px; }
  @media (max-width: 767px) { .header-search-input { min-width: 120px; } }
</style>
STYLE;

$top = <<<HTML
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/">
      <img src="img/anh1.jpg" alt="Logo BestShop">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="/">Trang chủ</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">Sản phẩm</a>
          <ul class="dropdown-menu" aria-labelledby="productsDropdown">
            <li><h6 class="dropdown-header">APPLE</h6></li>
            <li><a class="dropdown-item" href="/">Tất cả hãng iPhone</a></li>
            <li><a class="dropdown-item" href="/">iPhone 11</a></li>
            <li><a class="dropdown-item" href="/">iPhone 12</a></li>
            <li><a class="dropdown-item" href="/">iPhone 13</a></li>
            <li><a class="dropdown-item" href="/">iPhone 14</a></li>
            <li><a class="dropdown-item" href="/">iPhone 15</a></li>
            <li><hr class="dropdown-divider"></li>

            <li><h6 class="dropdown-header">SAMSUNG</h6></li>
            <li><a class="dropdown-item" href="/">Tất cả hãng Samsung</a></li>
            <li><a class="dropdown-item" href="/">Galaxy S23 Ultra</a></li>
            <li><a class="dropdown-item" href="/">Galaxy S24 Ultra</a></li>
            <li><hr class="dropdown-divider"></li>

            <li><h6 class="dropdown-header">OPPO</h6></li>
            <li><a class="dropdown-item" href="/">Tất cả hãng OPPO</a></li>
            <li><a class="dropdown-item" href="/">OPPO Reno8</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link" href="/">Phụ kiện</a></li>
        <li class="nav-item"><a class="nav-link" href="/">Khuyến mãi</a></li>
        <li class="nav-item"><a class="nav-link" href="/cm24?itm_source=navbar">Tin tức</a></li>
      </ul>

      <form class="d-flex me-3" role="search" action="/spotlight" method="GET">
        <input class="form-control header-search-input me-2" type="search" name="search" placeholder="Tìm kiếm sản phẩm..." aria-label="Search">
        <button class="btn btn-warning text-dark" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
      </form>

      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a class="nav-link" href="../dangnhap/dangnhap.php">Đăng nhập</a></li>
        <li class="nav-item"><a class="nav-link" href="../dangnhap/dangky.php">Đăng ký</a></li>

        <li class="nav-item position-relative">
          <a class="nav-link" href="giohang(nam).php"><i class="fa-solid fa-cart-shopping"></i>
            <span class="cart-count"><?php
                \$cart = [];
                if (isset(\$_SESSION['cart'])) {
                    \$cart = \$_SESSION['cart'];
                }
                \$count = 0;
                foreach (\$cart as \$item) {
                    \$count += \$item['qty'];
                }
                echo \$count;
            ?></span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
HTML;

$bot = <<<HTML
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-4">
        <h5>BestShop lắng nghe bạn!</h5>
        <p>Chúng tôi luôn trân trọng và mong đợi mọi ý kiến đóng góp từ khách hàng để nâng cấp trải nghiệm dịch vụ và sản phẩm tốt hơn nữa.</p>
        <a href="/" class="btn btn-warning text-dark">Đóng góp ý kiến</a>
      </div>

      <div class="col-md-2 mb-4">
        <h5>Chính sách</h5>
        <ul class="list-unstyled">
          <li><a href="/">Đổi trả 60 ngày</a></li>
          <li><a href="/">Khuyến mãi</a></li>
          <li><a href="/">Bảo mật</a></li>
          <li><a href="/">Giao hàng</a></li>
        </ul>
      </div>

      <div class="col-md-3 mb-4">
        <h5>Chăm sóc khách hàng</h5>
        <ul class="list-unstyled">
          <li><a href="/">Mua sắm 100% hài lòng</a></li>
          <li><a href="/">Hỏi đáp - FAQs</a></li>
        </ul>
      </div>

      <div class="col-md-3 mb-4">
        <h5>Liên hệ</h5>
        <p><u>HN:</u> TP Hà Nội</p>
      </div>
    </div>

    <hr class="border-secondary">
    <p class="text-center mb-0">&copy; 2025 BestShop. All rights reserved.</p>
  </div>

  <!-- Bootstrap JS bundle (Popper + JS) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</footer>
HTML;
?>
