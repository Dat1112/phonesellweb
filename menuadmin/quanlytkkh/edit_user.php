<?php
include '../form.php';
$conn = new mysqli("localhost", "root", "", "nhom8web");
if ($conn->connect_error) die("Kết nối thất bại: " . $conn->connect_error);

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<div class='alert alert-danger mt-4'>Không có ID tài khoản.</div>";
    exit;
}

// Lấy thông tin user
$sql = "SELECT * FROM user WHERE id='$id'";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    echo "<div class='alert alert-danger mt-4'>Không tìm thấy tài khoản.</div>";
    exit;
}
$row = $result->fetch_assoc();

// Xử lý cập nhật
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['txtTK']);
    $password = $conn->real_escape_string($_POST['txtMK']);
    $level = $conn->real_escape_string($_POST['level']);
    $fullName = $conn->real_escape_string($_POST['txtFullName']);
    $email = $conn->real_escape_string($_POST['txtEmail']);
    $phone = $conn->real_escape_string($_POST['txtPhone']);
    $diachi = $conn->real_escape_string($_POST['txtDiaChi']);

    // Hash mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sqlUpdate = "UPDATE user SET 
                    TaiKhoan='$username', 
                    MatKhau='$hashed_password', 
                    level='$level', 
                    HoTen='$fullName',
                    Email='$email',
                    Phone='$phone',
                    DiaChi='$diachi'
                  WHERE id='$id'";

    if ($conn->query($sqlUpdate) === TRUE) {
        echo "<div class='alert alert-success mt-4'>Cập nhật thành công!</div>";
        header("Refresh:1; url=quanlytk.php");
        exit;
    } else {
        echo "<div class='alert alert-danger mt-4'>Lỗi: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thông tin tài khoản</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<?php echo $style; ?>
</head>
<body>
<?php echo $top; ?>
<div class="container mt-5">
    <h2 class="text-center mb-4">Sửa tài khoản</h2>
    <div class="row">
    <!-- Cột trái: Form -->
    <div class="col-md-6">
        <form method="post" action="">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <div class="form-group">
                <label for="txtTK">Tên đăng nhập</label>
                <input type="text" class="form-control" id="txtTK" name="txtTK" value="<?php echo $row['TaiKhoan']; ?>" required>
            </div>

            <div class="form-group">
                <label for="txtMK">Mật khẩu</label>
                <input type="password" class="form-control" id="txtMK" name="txtMK" required>
            </div>

            <div class="form-group">
                <label for="txtFullName">Họ và tên</label>
                <input type="text" class="form-control" id="txtFullName" name="txtFullName" value="<?php echo $row['HoTen']; ?>" required>
            </div>

            <div class="form-group">
                <label for="txtEmail">Email</label>
                <input type="email" class="form-control" id="txtEmail" name="txtEmail" value="<?php echo $row['Email']; ?>">
            </div>

            <div class="form-group">
                <label for="txtPhone">Số điện thoại</label>
                <input type="text" class="form-control" id="txtPhone" name="txtPhone" value="<?php echo $row['Phone']; ?>">
            </div>

            <div class="form-group">
                <label for="txtDiaChi">Địa chỉ</label>
                <input type="text" class="form-control" id="txtDiaChi" name="txtDiaChi" value="<?php echo $row['DiaChi']; ?>">
            </div>

            <div class="form-group">
                <label for="level">Vai trò</label>
                <select class="form-control" id="level" name="level">
                    <option value="1" <?php if ($row['level'] == 1) echo 'selected'; ?>>Admin</option>
                    <option value="2" <?php if ($row['level'] == 2) echo 'selected'; ?>>Nhân viên</option>
                    <option value="0" <?php if ($row['level'] == 0) echo 'selected'; ?>>Khách hàng</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Cập nhật</button>
            <a href="quanlytk.php" class="mt-3 d-block">Trở về danh sách tài khoản</a>
        </form>
    </div>

    <!-- Cột phải: Đơn hàng -->
    <?php if ($row['level'] == 0): ?>
    <div class="col-md-6">
        <h4>Đơn hàng đã mua</h4>
        <table class="table table-bordered mt-2">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã đơn</th>
                    <th>Ngày tạo</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sqlDH = "SELECT id, ngaytao, trangthai FROM donhang WHERE uid = {$row['id']}";
                $resDH = $conn->query($sqlDH);
                $i = 0;
                if ($resDH->num_rows > 0) {
                    while ($dh = $resDH->fetch_assoc()) {
                        echo "<tr>
                                <td>" . (++$i) . "</td>
                                <td><a href='chitietdonhang.php?id={$dh['id']}'>DH{$dh['id']}</a></td>
                                <td>{$dh['ngaytao']}</td>
                                <td>{$dh['trangthai']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>Chưa có đơn hàng nào</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

</div>
<?php echo $bot; ?>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
