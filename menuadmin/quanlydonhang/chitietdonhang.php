<?php 
ob_start();
include '../form.php';
require_once '../../config/config.php';

$id = $_GET['id'];
$sqlall = "SELECT * FROM donhang WHERE id = $id";
$re = mysqli_query($conn, $sqlall);
$r = mysqli_fetch_assoc($re);

// Logic xác định bước tiếp theo
$trangthai = $r['trangthai'];
$next_status = '';
$button_text = '';

switch ($trangthai) {
    case 'Đang xử lý':
        $next_status = 'Đã xác nhận';
        $button_text = 'Xác nhận đơn hàng';
        break;
    case 'Đã xác nhận':
        $next_status = 'Đang giao hàng';
        $button_text = 'Bắt đầu giao hàng';
        break;
    case 'Đang giao hàng':
        $next_status = 'Đã hoàn thành';
        $button_text = 'Hoàn tất đơn hàng';
        break;
    case 'Đã hoàn thành':
        $next_status = '';
        $button_text = 'Đơn hàng đã hoàn tất';
        break;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi Tiết Đơn Hàng</title>
    <?php echo $style; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<?php echo $top; ?>

<div class="container mt-5">
    <h4 class="mb-4 fw-bold text-success"><i class="bi bi-receipt me-2"></i>Chi Tiết Đơn Hàng</h4>

    <!-- Thông tin đơn hàng -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-success text-white">
            <strong>Thông Tin Đơn Hàng</strong>
        </div>
        <div class="card-body">
            <p><strong>Mã đơn hàng:</strong> <?php echo $r['id']; ?></p>
            <p><strong>Mã hóa đơn:</strong> HD<?php echo str_pad($r['id'], 5, '0', STR_PAD_LEFT); ?></p>
            <p><strong>Ngày đặt hàng:</strong> <?php echo $r['ngaytao']; ?></p>
            <p><strong>Cập nhật gần nhất:</strong> <?php echo $r['ngaysua']; ?></p>

            <div class="mt-3">
                <label for="status"><strong>Trạng thái hiện tại:</strong></label>
                <input type="text" class="form-control bg-light" id="status" name="status" value="<?php echo $r['trangthai']; ?>" readonly>
            </div>
        </div>
    </div>

    <!-- Danh sách sản phẩm -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-warning">
            <strong>Sản phẩm</strong>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th>#</th>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Giá</th>
                        <th>Tổng</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php
                    $sql = "SELECT * FROM sanpham, chitietdonhang 
                            WHERE chitietdonhang.iddonhang = $id 
                            AND chitietdonhang.idsanpham = sanpham.id";
                    $result = mysqli_query($conn, $sql);
                    $tongtien = 0;
                    $stt = 0;
                    while ($row = mysqli_fetch_assoc($result)) {
                        $tong = $row['gia'] * $row['soluong'];
                        $tongtien += $tong;
                        echo "
                            <tr>
                                <td>" . ++$stt . "</td>
                                <td>" . $row['ten'] . "</td>
                                <td>" . $row['soluong'] . "</td>
                                <td>" . number_format($row['gia'], 0, ',', '.') . "₫</td>
                                <td>" . number_format($tong, 0, ',', '.') . "₫</td>
                            </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Thông tin giao hàng -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-info text-white">
            <strong>Thông Tin Giao Hàng</strong>
        </div>
        <div class="card-body">
            <p><strong>Người Nhận:</strong> <?php echo $r['hoten']; ?></p>
            <p><strong>Địa Chỉ:</strong> <?php echo $r['diachi']; ?></p>
            <p><strong>Số Điện Thoại:</strong> <?php echo $r['sdt']; ?></p>
            <p><strong>Email:</strong> <?php echo $r['email']; ?></p>
        </div>
    </div>

    <!-- Tổng kết -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-secondary text-white">
            <strong>Tổng Kết</strong>
        </div>
        <div class="card-body">
            <p><strong>Tổng Tiền Hàng:</strong> <?php echo number_format($tongtien, 0, ',', '.') . "₫"; ?></p>
            <p><strong>Phí Giao Hàng:</strong> 30.000₫</p>
            <h5><strong>Tổng Cộng:</strong> <?php echo number_format($tongtien + 30000, 0, ',', '.') . "₫"; ?></h5>
        </div>
    </div>

    <form method="post">
        <?php if ($next_status != '') { ?>
            <button type="submit" class="btn btn-success mb-5" name="capnhat">
                <i class="bi bi-arrow-repeat me-2"></i><?php echo $button_text; ?>
            </button>
        <?php } else { ?>
            <button class="btn btn-secondary mb-5" disabled><i class="bi bi-check2-circle me-2"></i><?php echo $button_text; ?></button>
        <?php } ?>
    </form>

    <?php
    if (isset($_POST['capnhat']) && $next_status != '') {
        $sqlsua = "UPDATE donhang SET trangthai ='$next_status', ngaysua = NOW() WHERE id = $id";
        mysqli_query($conn, $sqlsua);
        header("Location: chitietdonhang.php?id=$id");
        ob_end_flush();
    }
    ?>
</div>

<?php echo $bot; ?>
</body>
</html>
