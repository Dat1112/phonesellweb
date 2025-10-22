<?php
include '../form.php';
require_once '../../config/config.php';
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AD-DS DON HANG</title>

    <!-- Bootstrap & FontAwesome -->
    <link href="css/bootstrap-4.4.1.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <?php echo $style;?>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; }
        .content { margin-left: 220px; padding: 20px; }
        .content h1 { font-size: 24px; margin-bottom: 20px; }
        .table-container { background-color: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #00bfa5; color: #fff; }
        tr:hover { background-color: #f1f1f1; }
        .action-buttons { display: flex; gap: 10px; }
        .status-paid { color: #4caf50; }
        .status-unpaid { color: #f44336; }
        .filter-form .form-control, .filter-form button { margin-right: 10px; margin-bottom: 5px; }
    </style>
  </head>
  <body>
    <?php echo $top;?>

    <section class="mytitle text-center">
        <div class="container py-3">
            <strong class="text-black"><h3>DANH SÁCH ĐƠN HÀNG</h3></strong>
        </div>
    </section>

    <div class="container">
        <form method="post" class="filter-form d-flex flex-wrap align-items-center">
            <!-- Nút lọc trạng thái -->
            <button type="submit" class="btn btn-outline-secondary" name="all">Tất cả</button>
            <button type="submit" class="btn btn-outline-secondary" name="chuaduyet">Đang xử lý</button>
            <button type="submit" class="btn btn-outline-secondary" name="daduyet">Đã xác nhận</button>
            <button type="submit" class="btn btn-outline-secondary" name="danggiao">Đang giao hàng</button>
            <button type="submit" class="btn btn-outline-secondary" name="hoanthanh">Đã hoàn thành</button>
            <button type="submit" class="btn btn-outline-secondary" name="huy">Đã hủy</button>

            <!-- Tìm kiếm -->
            <input type="text" name="search" class="form-control ml-auto" placeholder="Tìm kiếm theo tên khách, mã đơn..." value="<?php echo $_POST['search'] ?? ''; ?>">
            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Tìm</button>

            <!-- Bộ lọc theo ngày -->
            <select name="filter_date" class="form-control">
                <option value="">Ngày đặt</option>
                <option value="today" <?php if(isset($_POST['filter_date']) && $_POST['filter_date']=='today') echo 'selected'; ?>>Hôm nay</option>
                <option value="week" <?php if(isset($_POST['filter_date']) && $_POST['filter_date']=='week') echo 'selected'; ?>>Tuần này</option>
                <option value="month" <?php if(isset($_POST['filter_date']) && $_POST['filter_date']=='month') echo 'selected'; ?>>Tháng này</option>
            </select>

            <!-- Sắp xếp theo tiền -->
            <select name="sort_money" class="form-control">
                <option value="">Sắp xếp tiền</option>
                <option value="asc" <?php if(isset($_POST['sort_money']) && $_POST['sort_money']=='asc') echo 'selected'; ?>>Tăng dần</option>
                <option value="desc" <?php if(isset($_POST['sort_money']) && $_POST['sort_money']=='desc') echo 'selected'; ?>>Giảm dần</option>
            </select>
        </form>
    </div>

    <div class="content">
        <div class="table-container" align="center">
            <table>
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã</th>
                        <th>Tên</th>
                        <th>Ngày đặt hàng</th>
                        <th>Số điện thoại</th>
                        <th>Số tiền</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Xử lý lọc
                    $sqlall = "SELECT * FROM donhang WHERE 1=1";

                    if(isset($_POST['chuaduyet'])) $sqlall .= " AND trangthai='Đang xử lý'";
                    if(isset($_POST['daduyet'])) $sqlall .= " AND trangthai='Đã xác nhận'";
                    if(isset($_POST['danggiao'])) $sqlall .= " AND trangthai='Đang giao hàng'";
                    if(isset($_POST['hoanthanh'])) $sqlall .= " AND trangthai='Đã hoàn thành'";
                    if(isset($_POST['huy'])) $sqlall .= " AND trangthai='Đã hủy'";

                    // Tìm kiếm
                    if(!empty($_POST['search'])){
                        $search = $conn->real_escape_string($_POST['search']);
                        $sqlall .= " AND (hoten LIKE '%$search%' OR id LIKE '%$search%')";
                    }

                    // Lọc ngày
                    if(!empty($_POST['filter_date'])){
                        $today = date('Y-m-d');
                        if($_POST['filter_date']=='today') $sqlall .= " AND DATE(ngaytao)='$today'";
                        if($_POST['filter_date']=='week') $sqlall .= " AND YEARWEEK(ngaytao,1) = YEARWEEK(CURDATE(),1)";
                        if($_POST['filter_date']=='month') $sqlall .= " AND MONTH(ngaytao) = MONTH(CURDATE()) AND YEAR(ngaytao) = YEAR(CURDATE())";
                    }

                    // Sắp xếp tiền
                    if(!empty($_POST['sort_money'])){
                        if($_POST['sort_money']=='asc') $sqlall .= " ORDER BY tongtien ASC";
                        if($_POST['sort_money']=='desc') $sqlall .= " ORDER BY tongtien DESC";
                    }

                    $re = mysqli_query($conn, $sqlall);
                    $stt = 0;
                    while($r=mysqli_fetch_assoc($re)){
                        $stt++;
                        $status_class = ($r['trangthai']=='Đã hoàn thành') ? 'status-paid' : 'status-unpaid';
                        echo "<tr>
                            <td>{$stt}</td>
                            <td>{$r['id']}</td>
                            <td>{$r['hoten']}</td>
                            <td>{$r['ngaytao']}</td>
                            <td>{$r['sdt']}</td>
                            <td>".number_format($r['tongtien'],0,',','.')." VNĐ</td>
                            <td class='{$status_class}'>{$r['trangthai']}</td>
                            <td class='action-buttons'>
                                <a class='btn btn-info' href='chitietdonhang.php?id={$r['id']}'>Xem</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

<?php echo $bot;?>

<script src="js/jquery-3.4.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap-4.4.1.js"></script>
</body>
</html>
