<?php include '../form.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý tài khoản khách hàng</title>
  <?php echo $style; ?>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      margin: 0;
      padding: 20px;
      background-color: #f4f4f4;
    }

    .container {
      width: 100%;
      max-width: 1200px;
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

    .filter-buttons {
      text-align: center;
      margin-bottom: 20px;
    }

    .filter-buttons button {
      background-color: #2E6D2E;
      color: white;
      border: none;
      padding: 8px 16px;
      margin: 0 5px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 500;
      transition: 0.2s;
    }

    .filter-buttons button:hover,
    .filter-buttons button.active {
      background-color: #ffc107;
      color: #333;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      cursor: pointer;
    }

    th, td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: center;
    }

    th {
      background-color: #f2f2f2;
    }

    .btn {
      padding: 5px 8px;
      margin: 2px;
      border: none;
      cursor: pointer;
      border-radius: 4px;
    }

    .edit {
      background-color: #4CAF50;
      color: white;
    }

    .delete {
      background-color: #f44336;
      color: white;
    }

    .add {
      display: inline-block;
      background-color: #007bff;
      color: white;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 5px;
      margin-top: 10px;
    }
  </style>
</head>
<body>
<?php echo $top; ?>
<div class="container">
  <h2>DANH SÁCH TÀI KHOẢN</h2>

  <!-- Các nút lọc -->
  <div class="filter-buttons">
    <button class="active" onclick="filterTable('Admin')">Admin</button>
    <button onclick="filterTable('Nhân viên')">Nhân viên</button>
  </div>

  <table id="userTable">
    <thead>
      <tr>
        <th>STT</th>
        <th>MÃ TK</th>
        <th>TÊN ĐĂNG NHẬP</th>
        <th>TÊN NGƯỜI DÙNG</th>
        <th>Email</th>
        <!-- ❌ Bỏ cột Mật khẩu -->
        <th>VAI TRÒ</th>
        <th>Thao tác</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $conn = new mysqli("localhost", "root", "", "nhom8web");
        if ($conn->connect_error) die("Kết nối thất bại: " . $conn->connect_error);

        $sql = "SELECT id, TaiKhoan, HoTen, Email, level 
                FROM user 
                WHERE level IN (1,2)";
        $result = $conn->query($sql);

        $stt = 0;
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $role = ($row['level'] == 1) ? 'Admin' : 'Nhân viên';
                $stt++;

                echo "<tr data-role='{$role}' onclick='goToUser({$row['id']})'>
                        <td>{$stt}</td>
                        <td>{$row['id']}</td>
                        <td>{$row['TaiKhoan']}</td>
                        <td>{$row['HoTen']}</td>
                        <td>{$row['Email']}</td>
                        <!-- ❌ Không in mật khẩu -->
                        <td>{$role}</td>
                        <td>
                          <form action='edit_user.php' method='get' style='display:inline;' onclick='event.stopPropagation();'>
                            <input type='hidden' name='id' value='{$row['id']}'>
                            <button class='btn edit' type='submit'>Sửa</button>
                          </form>
                          <form action='delete_user.php' method='post' style='display:inline;' onclick='event.stopPropagation();'>
                            <input type='hidden' name='id' value='{$row['id']}'>
                            <button class='btn delete' type='submit'>Xóa</button>
                          </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Không có dữ liệu</td></tr>";
        }
        $conn->close();
      ?>
    </tbody>
  </table>
  <a href="add_user.php" class="add">Nhập thêm</a>
</div>
<?php echo $bot; ?>

<script>
function filterTable(role) {
  const rows = document.querySelectorAll("#userTable tbody tr");
  const buttons = document.querySelectorAll(".filter-buttons button");
  
  buttons.forEach(btn => btn.classList.remove("active"));
  event.target.classList.add("active");

  rows.forEach(row => {
    if (row.getAttribute("data-role") === role) {
      row.style.display = "";
    } else {
      row.style.display = "none";
    }
  });
}

function goToUser(id) {
  window.location.href = "edit_user.php?id=" + id;
}
</script>
</body>
</html>
