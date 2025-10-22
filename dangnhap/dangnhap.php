<?php
/*
  WARNING: THIS IS INSECURE SAMPLE (for learning/demo only)
  - Mật khẩu được so sánh trực tiếp với giá lưu trong DB (plain-text).
  - KHÔNG DÙNG cách này trên production. Thay bằng password_hash/password_verify.
*/

ob_start();
session_start();
require_once 'connect.php'; // file này phải gán $link = mysqli_connect(...)

$error_message = "";

if (isset($_POST['btnDangNhap'])) {
    // Lấy input, bảo vệ sơ bộ bằng mysqli_real_escape_string
    $tkNhap = mysqli_real_escape_string($link, trim($_POST['txtTK'] ?? ''));
    $mkNhap = mysqli_real_escape_string($link, trim($_POST['txtMK'] ?? ''));

    if ($tkNhap === '' || $mkNhap === '') {
        $error_message = "<div class='alert alert-danger'>Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.</div>";
    } else {
        $sqlSelectTK = "SELECT * FROM user WHERE TaiKhoan = '$tkNhap' LIMIT 1";
        $result = mysqli_query($link, $sqlSelectTK);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $mkdb = $row['MatKhau']; // Giả định mật khẩu lưu ở dạng plain text
            $level = $row['level'] ?? 0;

            // SO SÁNH TRỰC TIẾP (INSECURE)
            if ($mkNhap === $mkdb) {
                // Lưu thông tin người dùng vào session (ví dụ cùi như yêu cầu)
                $_SESSION['user'] = [
                    'HoTen' => $row['HoTen'] ?? '',
                    'TaiKhoan' => $row['TaiKhoan'] ?? '',
                    'MatKhau' => $mkNhap, // NOTE: lưu mật khẩu trong session không an toàn
                    'Phone' => $row['Phone'] ?? '',
                    'Email' => $row['Email'] ?? '',
                    'DiaChi' => $row['DiaChi'] ?? '',
                    'id' => $row['id'] ?? '',
                    'level' => $level
                ];

                // Điều hướng theo level
                if ($level == 1) {
                    header("Location: ../menuadmin/menu/ad_khung.php");
                    ob_end_flush();
                    exit();
                } elseif ($level == 2) {
                    header("Location: ../menuadmin/menu/nv_khung.php");
                    ob_end_flush();
                    exit();
                } else {
                    header("Location: ../menuuser/index1.php");
                    ob_end_flush();
                    exit();
                }
            } else {
                $error_message = "<div class='alert alert-danger'>Mật khẩu hoặc tên tài khoản không đúng.</div>";
            }
        } else {
            $error_message = "<div class='alert alert-warning'>Không tìm thấy tài khoản.</div>";
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng nhập (Demo plain-text)</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <style>
    body { background: linear-gradient(135deg,#f8fafc,#eef2ff); min-height:100vh; display:flex; align-items:center; justify-content:center; }
    .card-login { max-width:460px; width:100%; border-radius:12px; box-shadow:0 10px 30px rgba(13,38,76,0.1); }
    .insecure-note { font-size:0.85rem; color:#7c2d2d; background:#fff4f4; border:1px solid #ffd6d6; padding:8px 12px; border-radius:8px; }
  </style>
</head>
<body>

  <div class="card card-login">
    <div class="card-body p-4">
      <div class="d-flex align-items-center mb-3">
        <div class="me-3">
          <i class="fa-solid fa-user-lock fa-2x text-primary"></i>
        </div>
        <div>
          <h4 class="mb-0">Đăng nhập</h4>
          <small class="text-muted">Sử dụng tài khoản của bạn</small>
        </div>
      </div>

      <!-- INSECURE WARNING -->
      <div class="insecure-note mb-3">
        <strong>Cảnh báo:</strong> Đây là demo **so sánh mật khẩu plain-text** (không an toàn). Chỉ dùng để thử nghiệm/cục bộ.
      </div>

      <!-- Hiển thị lỗi -->
      <?php if (!empty($error_message)) { echo $error_message; } ?>

      <form action="" method="POST" novalidate>
        <div class="mb-3">
          <label for="txtTK" class="form-label">Tên đăng nhập</label>
          <input type="text" class="form-control" id="txtTK" name="txtTK" placeholder="Nhập tên đăng nhập" value="<?php echo isset($_POST['txtTK']) ? htmlspecialchars($_POST['txtTK']) : ''; ?>">
        </div>

        <div class="mb-3">
          <label for="txtMK" class="form-label">Mật khẩu</label>
          <input type="password" class="form-control" id="txtMK" name="txtMK" placeholder="Nhập mật khẩu">
        </div>

        <div class="d-grid gap-2 mb-3">
          <button type="submit" name="btnDangNhap" class="btn btn-primary">
            <i class="fa-solid fa-right-to-bracket"></i> Đăng nhập
          </button>
        </div>

        <div class="text-center">
          <small>Bạn chưa có tài khoản? <a href="dangky.php">Đăng ký</a></small>
        </div>
      </form>
    </div>
    <div class="card-footer text-muted small">
      <div class="container d-flex justify-content-between">
        <span>Demo login (plain-text)</span>
        <span>Không dùng cho production</span>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS (Bundle) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
