<?php include '../form.php'; ?> 
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quản lý hóa đơn</title>
<?php echo $style; ?>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { font-family: "Segoe UI", Arial, sans-serif; background: #f4f4f4; padding: 20px; }
    h2 { text-align: center; color: #2E6D2E; margin-bottom: 30px; }
    .frame { background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); margin-bottom: 20px; }
    .frame h4 { margin-bottom: 15px; color: #2E6D2E; }
    .table-wrapper { max-height: 500px; overflow-y: auto; }
    table th, table td { text-align: center; }
    .btn-action { margin-top: 5px; margin-right: 5px; }
</style>
</head>
<body>
    <?php echo $top; ?>
<div class="container">
    <h2>Thêm hóa đơn</h2>
    <div class="row">
        <!-- Bên trái: sản phẩm đã chọn -->
        <div class="col-md-7 frame">
            <h4>Giỏ hàng</h4>
            <input type="text" class="form-control mb-2" placeholder="Tìm sản phẩm..." id="searchSelected" onkeyup="filterSelectedProducts()">
            <div class="table-wrapper">
                <table class="table table-bordered table-sm" id="selectedTable">
                    <thead>
                        <tr>
                            <th>Mã SP</th>
                            <th>Tên SP</th>
                            <th>Giá</th>
                            <th style="width:80px;">Số lượng</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Sản phẩm giả lập -->
                        <tr>
                            <td>SP001</td>
                            <td>Iphone</td>
                            <td>300000</td>
                            <td><input type="number" value="1" min="1" class="form-control form-control-sm" onchange="updateTotal()"></td>
                            <td>
                                <button class="btn btn-info btn-sm btn-action" onclick="viewProduct(this)">Xem</button>
                                <button class="btn btn-danger btn-sm btn-action" onclick="removeProduct(this)">Xóa</button>
                            </td>
                        </tr>
                        <tr>
                            <td>SP002</td>
                            <td>Iphone1</td>
                            <td>700000</td>
                            <td><input type="number" value="1" min="1" class="form-control form-control-sm" onchange="updateTotal()"></td>
                            <td>
                                <button class="btn btn-info btn-sm btn-action" onclick="viewProduct(this)">Xem</button>
                                <button class="btn btn-danger btn-sm btn-action" onclick="removeProduct(this)">Xóa</button>
                            </td>
                        </tr>
                        <tr>
                            <td>SP003</td>
                            <td>Iphone2</td>
                            <td>450000</td>
                            <td><input type="number" value="1" min="1" class="form-control form-control-sm" onchange="updateTotal()"></td>
                            <td>
                                <button class="btn btn-info btn-sm btn-action" onclick="viewProduct(this)">Xem</button>
                                <button class="btn btn-danger btn-sm btn-action" onclick="removeProduct(this)">Xóa</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bên phải: thông tin khách hàng + đơn hàng -->
        <div class="col-md-5">
            <!-- Thông tin khách hàng -->
            <div class="frame mb-3">
                <h4>Thông tin khách hàng</h4>
                <div class="form-group">
                    <label>Tìm khách hàng</label>
                    <input type="text" class="form-control" placeholder="Nhập tên khách hàng..." id="searchCustomer" onkeyup="filterCustomer()">
                </div>
                <div class="form-group">
                    <label>Tên khách hàng</label>
                    <input type="text" class="form-control" id="customerName">
                </div>
                <div class="form-group">
                    <label>Địa chỉ</label>
                    <input type="text" class="form-control" id="customerAddress">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" id="customerEmail">
                </div>
                <div class="form-group">
                    <label>Điện thoại</label>
                    <input type="text" class="form-control" id="customerPhone">
                </div>
            </div>

            <!-- Thông tin đơn hàng -->
            <div class="frame">
                <h4>Thông tin đơn hàng</h4>
                <div class="form-group">
                    <label>Phương thức thanh toán</label>
                    <select class="form-control" id="paymentMethod">
                        <option value="Tiền mặt">Tiền mặt</option>
                        <option value="Chuyển khoản">Chuyển khoản</option>
                        <option value="Thẻ">Thẻ</option>
                        <option value="Ví điện tử">Ví điện tử</option>
                    </select>
                    <label>Giảm giá (VND)</label>
                    <input type="number" class="form-control" id="discount" value="0" min="0" onchange="updateTotal()">
                </div>
                <div class="form-group">
                    <label>Tổng tiền</label>
                    <input type="text" class="form-control" id="totalPrice" readonly value="0">
                </div>
                <button class="btn btn-primary btn-block btn-action" onclick="createInvoice()">Tạo hóa đơn</button>
                <button class="btn btn-warning btn-block btn-action" onclick="printInvoice()">In hóa đơn</button>
                <button class="btn btn-success btn-block btn-action" onclick="saveInvoice()">Lưu hóa đơn</button>
            </div>
        </div>
    </div>
</div>

<script>
// Xóa sản phẩm
function removeProduct(btn){
    btn.parentElement.parentElement.remove();
    updateTotal();
}

// Xem sản phẩm
function viewProduct(btn){
    const row = btn.parentElement.parentElement;
    const name = row.cells[1].innerText;
    const price = row.cells[2].innerText;
    alert(`Thông tin sản phẩm:\nTên: ${name}\nGiá: ${price}`);
}

// Tính tổng tiền
function updateTotal(){
    let total = 0;
    const rows = document.querySelectorAll("#selectedTable tbody tr");
    rows.forEach(r => {
        const price = parseInt(r.cells[2].innerText);
        const qty = parseInt(r.cells[3].children[0].value);
        total += price * qty;
    });
    const discount = parseInt(document.getElementById('discount').value) || 0;
    total -= discount;
    if(total<0) total = 0;
    document.getElementById('totalPrice').value = total;
}

// Tìm sản phẩm trong danh sách đã chọn
function filterSelectedProducts(){
    const input = document.getElementById('searchSelected').value.toLowerCase();
    const rows = document.querySelectorAll("#selectedTable tbody tr");
    rows.forEach(r => {
        const name = r.cells[1].innerText.toLowerCase();
        r.style.display = name.includes(input) ? "" : "none";
    });
}

// Tìm khách hàng (giả lập)
function filterCustomer(){
    const input = document.getElementById('searchCustomer').value.toLowerCase();
    const customers = [
        {name:'Nguyễn Văn A', address:'Hà Nội', email:'a@gmail.com', phone:'0912345678'},
        {name:'Trần Thị B', address:'Hồ Chí Minh', email:'b@gmail.com', phone:'0987654321'},
        {name:'Lê Văn C', address:'Đà Nẵng', email:'c@gmail.com', phone:'0909123456'}
    ];
    const cust = customers.find(c=>c.name.toLowerCase().includes(input));
    if(cust){
        document.getElementById('customerName').value = cust.name;
        document.getElementById('customerAddress').value = cust.address;
        document.getElementById('customerEmail').value = cust.email;
        document.getElementById('customerPhone').value = cust.phone;
    }
}

// Giả lập tạo, in, lưu hóa đơn
function createInvoice(){ alert("Hóa đơn đã được tạo (giả lập)!"); }
function printInvoice(){ alert("In hóa đơn (giả lập)!"); }
function saveInvoice(){ alert("Hóa đơn đã được lưu (giả lập)!"); }

updateTotal();
</script>
<?php echo $bot; ?>
</body>
</html>
