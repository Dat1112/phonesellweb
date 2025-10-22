<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BestShop</title>

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <style>
    body { background: #fff; }
    .navbar-dark .nav-link { color: #fff !important; }
    .navbar-dark .nav-link:hover { color: #ffc107 !important; }
  </style>
</head>

<div class="site-wrapper">
  <header class="site-header">

    <!-- 🔹 Topbar -->
    <div class="bg-dark text-light py-1 px-3 d-flex justify-content-between align-items-center">
      <div></div>
      <ul class="nav">
        <li class="nav-item">
          <a href="/page/trung-tam-dich-vu-khach-hang" class="nav-link text-light small">
            Trung tâm CSKH
          </a>
        </li>
        <?php if (!isset($_SESSION['user'])) { ?>
          <li class="nav-item"><a href="../dangnhap/dangnhap.php" class="nav-link text-light small">Đăng nhập</a></li>
          <li class="nav-item"><a href="../dangnhap/dangky.php" class="nav-link text-light small">Đăng ký</a></li>
        <?php } else { ?>
          <li class="nav-item"><a href="../dangnhap/logout.php" class="nav-link text-light small">Đăng xuất</a></li>
          <?php $user = $_SESSION['user']; ?>
        <?php } ?>
      </ul>
    </div>

    <!-- 🔹 Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-black py-2">
      <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="index1.php">
          <img src="img/anh1.jpg" alt="Logo" style="height: 45px; border-radius: 6px; margin-right: 8px;">
          <!-- <span class="fw-bold text-warning">BestShop</span> -->
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">

            <!-- Dropdown Sản phẩm -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Sản phẩm</a>
              <ul class="dropdown-menu">
                <li><h6 class="dropdown-header">APPLE</h6></li>
                <li><a class="dropdown-item" href="index1.php?op=iphone">Tất cả iPhone</a></li>
                <?php
                $iphone = mysqli_query($conn, "SELECT * FROM danhmuc WHERE ten LIKE '%iphone%'");
                while($r0 = mysqli_fetch_assoc($iphone)){ ?>
                  <li><a class="dropdown-item" href="index1.php?op=<?php echo $r0['ten']; ?>"><?php echo $r0['ten']; ?></a></li>
                <?php } ?>

                <li><hr class="dropdown-divider"></li>
                <li><h6 class="dropdown-header">SAMSUNG</h6></li>
                <?php
                $samsung = mysqli_query($conn, "SELECT * FROM danhmuc WHERE ten LIKE '%samsung%'");
                while($r0 = mysqli_fetch_assoc($samsung)){ ?>
                  <li><a class="dropdown-item" href="index1.php?op=<?php echo $r0['ten']; ?>"><?php echo $r0['ten']; ?></a></li>
                <?php } ?>

                <li><hr class="dropdown-divider"></li>
                <li><h6 class="dropdown-header">OPPO</h6></li>
                <?php
                $oppo = mysqli_query($conn, "SELECT * FROM danhmuc WHERE ten LIKE '%oppo%'");
                while($r0 = mysqli_fetch_assoc($oppo)){ ?>
                  <li><a class="dropdown-item" href="index1.php?op=<?php echo $r0['ten']; ?>"><?php echo $r0['ten']; ?></a></li>
                <?php } ?>
              </ul>
            </li>

            <!-- 🔹 Tra cứu đơn hàng -->
            <li class="nav-item">
              <a class="nav-link" href="tracuu_donhang.php"><i class="bi bi-truck"></i> Tra cứu đơn hàng</a>
            </li>
          </ul>

          <!-- 🔹 Search -->
          <form class="d-flex me-3" method="GET" action="index1.php">
            <input class="form-control me-2" type="search" placeholder="Tìm kiếm..." name="search">
            <button class="btn btn-warning text-black" type="submit"><i class="bi bi-search"></i></button>
          </form>

          <!-- 🔹 User + Cart -->
          <div class="d-flex align-items-center">
            <a href="TrangCNND.php" class="text-light me-3">
              <i class="bi bi-person-circle fs-5"></i>
            </a>
            <a href="giohang(nam).php" class="position-relative text-light">
              <i class="bi bi-cart3 fs-5"></i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                <?php
                $count = 0;
                if (isset($_SESSION['cart'])) {
                  foreach ($_SESSION['cart'] as $item) $count += $item['qty'];
                }
                echo $count;
                ?>
              </span>
            </a>
          </div>
        </div>
      </div>
    </nav>
  </header>
</div>
