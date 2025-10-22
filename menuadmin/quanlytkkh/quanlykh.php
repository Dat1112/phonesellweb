<?php include '../form.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Danh sách khách hàng</title>
<?php echo $style; ?>
<style>
body {
    font-family: "Segoe UI", Arial, sans-serif;
    margin: 0; padding: 20px;
    background-color: #f4f4f4;
}
.container {
    width: 100%; max-width: 1200px;
    margin: auto;
    background: white;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    border-radius: 8px;
}
h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2E6D2E;
}
.table-search {
    margin-bottom: 15px;
    display: flex;
    justify-content: flex-end;
}
.table-search input {
    padding: 5px 10px;
    width: 250px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
.table-search button {
    margin-left: 5px;
    padding: 5px 10px;
    border: none;
    background-color: #2E6D2E;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}
th {
    background-color: #f2f2f2;
}
tr:hover {
    background-color: #f9f9f9;
    cursor: pointer;
}
</style>
</head>
<body>
<?php echo $top; ?>
<div class="container">
    <h2>DANH SÁCH KHÁCH HÀNG</h2>

    <!-- Tìm kiếm -->
    <div class="table-search">
        <form method="GET">
            <input type="text" name="search" placeholder="Tìm kiếm theo tên hoặc email..." value="<?php echo $_GET['search'] ?? ''; ?>">
            <button type="submit">Tìm</button>
        </form>
    </div>

    <table id="customerTable">
        <thead>
            <tr>
                <th>STT</th>
                <th>MÃ TK</th>
                <th>TÊN ĐĂNG NHẬP</th>
                <th>HỌ TÊN</th>
                <th>Email</th>
                <th>Địa chỉ</th>
                <th>Điện thoại</th>
                <th>Đơn hàng đã mua</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $conn = new mysqli("localhost", "root", "", "nhom8web");
            if ($conn->connect_error) die("Kết nối thất bại: " . $conn->connect_error);

            $search = $conn->real_escape_string($_GET['search'] ?? '');
            $sql = "SELECT * FROM user WHERE level=0";
            if($search != '') {
                $sql .= " AND (HoTen LIKE '%$search%' OR Email LIKE '%$search%')";
            }
            $sql .= " ORDER BY id DESC";
            $result = $conn->query($sql);

            $stt = 0;
            while($row = $result->fetch_assoc()) {
                $stt++;

                // Lấy danh sách đơn hàng giả lập
                $orders = $conn->query("SELECT id, ngaytao, trangthai, tongtien FROM donhang WHERE id='{$row['id']}' ORDER BY ngaytao DESC");
                $order_list = '';
                while($order = $orders->fetch_assoc()) {
                    $order_list .= "<a href='chitietdonhang.php?id={$order['id']}'>DH{$order['id']}</a><br>";
                }

                echo "<tr onclick='goToUser({$row['id']})'>
                        <td>{$stt}</td>
                        <td>{$row['id']}</td>
                        <td>{$row['TaiKhoan']}</td>
                        <td>{$row['HoTen']}</td>
                        <td>{$row['Email']}</td>
                        <td>{$row['DiaChi']}</td>
                        <td>{$row['Phone']}</td>
                        <td>{$order_list}</td>
                      </tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
</div>
<?php echo $bot; ?>

<script>
function goToUser(id){
    window.location.href = "edit_user.php?id=" + id;
}
</script>
</body>
</html>
