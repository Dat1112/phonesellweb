<?php 
session_start();
require_once '../config/config.php';
include 'form.php';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Web Bán Điện Thoại</title>
    <meta property="og:type" content="website">

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/owlcarousel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/owlcarousel/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/App.css">

    <!-- JS -->
    <script src="assets/vendors/jquery.min.js"></script>
    <script src="assets/owlcarousel/owl.carousel.js"></script>

    <?php echo $style;?>
</head>

<body>
<div class="site-wrapper has-topbar" id="site-wrapper">
<?php include 'head.php'?>

<!-- Nội dung chính -->
<section class="mymaincontent">
<div class="container-fluid p-0">


    <!-- Banner -->
    <!-- <div id="carouselExampleIndicators" class="carousel slide my-3" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active"><img src="Img/anhbn1.PNG" class="d-block w-100"></div>
            <div class="carousel-item"><img src="Img/anhbn2.PNG" class="d-block w-100"></div>
            <div class="carousel-item"><img src="Img/anhbn.PNG" class="d-block w-100"></div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div> -->

            <div class="container-fluid mt-3">
  <div class="row">
    <!-- Sidebar bên trái -->
    <div class="col-md-2 pe-0"> <!-- pe-0 để sát lề phải -->
      <div class="list-group shadow-sm rounded-3" style="border: none;">
        <div class="list-group-item text-center fw-bold" 
             style="background-color: #ffc107; color: #000; font-size: 1.05rem; border: none;">
          HÃNG SẢN XUẤT
        </div>
        <?php 
          $hang = "SELECT * FROM hangsanpham";
          $lenhhang = mysqli_query($conn, $hang);
          while ($dshang = mysqli_fetch_assoc($lenhhang)) {
        ?>
          <a href="index1.php?hang=<?php echo $dshang['tenhang']; ?>" 
             class="list-group-item list-group-item-action text-dark"
             style="border: none; padding: 10px 15px; font-weight: 500; font-family: 'Segoe UI', sans-serif;">
            <?php echo $dshang['tenhang']; ?>
          </a>
        <?php } ?>
      </div>
    </div>

    <!-- Nội dung sản phẩm bên phải -->
    <div class="col-md-10">

	
    
   
   			<div class="product-list mb-3 mt-5">
				<form class="form-inline" method="GET" action="">
					<?php
//					if (isset($_GET['search'])) {
//    				$op = trim($_GET['search']);					
//					}
//                else if (isset($_GET['op'])) {
//                    $op = trim($_GET['op']);                   
//                } 
//				else if (isset($_GET['hang'])) {
//                    $op = trim($_GET['hang']);                 
//                }
					?>
   <div class="d-flex justify-content-end align-items-center gap-2 mb-2">
  <select class="form-select form-select-sm w-auto" id="sortOptions" name="sort">
    <option value="gia_asc<?= isset($op) ? '?hang='.$op : '' ?>">Giá thấp → cao</option>
    <option value="gia_desc">Giá cao → thấp</option>
    <option value="ngay_dang_desc">Mới nhất</option>
    <option value="ngay_dang_asc">Cũ nhất</option>
    <option value="luong_mua_desc">Mua nhiều → ít</option>
    <option value="luong_mua_asc">Mua ít → nhiều</option>
  </select>

  <button type="submit" class="btn btn-outline-dark btn-sm" title="Lọc">
    <i class="bi bi-funnel"></i>
  </button>
</div>


</form>
				

    <div class="product_title border-bottom">
        <strong class="bg-white text-black">
            <h1>
                <?php 
	
				if(isset($_POST['page'])){
					$page = $_POST['trang'];
				}else { $page = '';}
					
				if($page==''|| $page ==1){
					$begin = 0;
				}else {$begin = ($page * 4)-4;}
                $sql = "SELECT * FROM sanpham WHERE soluong > 0";
					if (isset($_GET['search'])) {
    				$op = trim($_GET['search']);
					$sqlpage = $sql." AND ten LIKE '%" . $op . "%'";
					$sql .= " AND ten LIKE '%" . $op . "%'LIMIT $begin,4";
					
					echo "Kết quả cho: " . $op;
					}

                else if (isset($_GET['op'])) {
                    $op = trim($_GET['op']);
					$sqlpage = $sql." AND danhmuc LIKE '%" . $op . "%'";
                    $sql .= " AND danhmuc LIKE '%" . $op . "%'LIMIT $begin,4";
                    echo "Kết quả cho : " . $op;
                } 
				else if (isset($_GET['hang'])) {
                    $op = trim($_GET['hang']);
					$sqlpage = $sql." AND hang LIKE '%" . $op . "%'";
                    $sql .= " AND hang LIKE '%" . $op . "%'LIMIT $begin,4";
                    echo "Hãng sản xuất : " . $op;
                }
				else {
					$sqlpage = $sql;
					$sql .= " LIMIT $begin,4";
                    echo "Danh sách sản phẩm";
                }
                ?>
            </h1>
        </strong> 
    </div>
    <div class="product_list-s py-3">
        <div class="row">
            <?php
            $check = mysqli_query($conn, $sql);
            $max = 0;
            while ($r = mysqli_fetch_assoc($check)) {
                if ($max >= 12) {
                    break;
                }
                $max++;
            ?>
                <div class="col-md-3">
                    <a href="KH-TTCHITIETSP.php?spid=<?php echo $r['id']; ?>">
                        <img src="../image/<?php echo $r['anh']; ?>" width="150" alt="Image">
                    </a>
                    <h6><?php echo $r['ten']; ?></h6>
                    <h5 class="red-text">
                        <?php echo number_format($r['giaban'], 0, ',', '.') . " VNĐ"; ?>
                    </h5>
                </div>
            <?php 
            } 
            ?>
        </div>
		<?php $sqltrang = mysqli_query($conn,$sqlpage);
			$rowcount = mysqli_num_rows($sqltrang);		
			$trang = ceil($rowcount/4);
		?>
		<ul class="pagination justify-content-center" >
			<?php for($i=1;$i<=$trang;$i++){?>
			<form method="post">
				<input type="hidden" name="trang" value="<?php echo $i?>">
					<li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
						<button class="page-link" type="submit" name="page" value="<?php echo $i; ?>">
							<?php echo $i; ?>
						</button>
					</li>


				</form>
    <?php }?>
</ul>

    </div>
</div>

		
			<div class="product-list mb-3 mt-5">
        <div class="product_title border-bottom">
            <strong class ="bg-white text-back"><h1>Iphone</h1></strong>
         </div>
         <div class="product_list-s py-3">
            <div class="row">
				<?php
				if(isset($_POST['page1'])){
					$page1 = $_POST['trang1'];
				}else { $page1 = '';}
					
				if($page1==''|| $page1 ==1){
					$begin1 = 0;
				}else {$begin1 = ($page1 * 4)-4;}
				
				
            $sql = "SELECT * FROM sanpham WHERE ten LIKE '%iphone%' AND soluong > 0 LIMIT $begin1,4";
			$sqlpage = "SELECT * FROM sanpham WHERE ten LIKE '%iphone%' AND soluong > 0";
            $check = mysqli_query($conn, $sql);
			$max=0;
            while ($r = mysqli_fetch_assoc($check) ) {
				if ($max >= 12) {
						break;
					}
					$max++;
            ?>
                <div class="col-md-3">
                    <a href="KH-TTCHITIETSP.php?spid=<?php echo $r['id'];?>"><img src="../image/<?php echo $r['anh']; ?>" width="150" alt="Image"></a>
                        <h6 ><?php echo $r['ten'];?></h6>
                        <h5 class="red-text"><?php echo number_format($r['giaban'], 0, ',', '.') . " VNĐ";?></h5>
				</div>
				<?php } ?>
            </div>
			 <?php $sqltrang = mysqli_query($conn,$sqlpage);
			$rowcount = mysqli_num_rows($sqltrang);		
			$trang = ceil($rowcount/4);
		?>
		<ul class="pagination justify-content-center" >
			<?php for($i=1;$i<=$trang;$i++){?>
			<form method="post">
				<input type="hidden" name="trang1" value="<?php echo $i?>">
					<li class="page-item <?php echo ($i == $page1) ? 'active' : ''; ?>">
						<button class="page-link" type="submit" name="page1" value="<?php echo $i; ?>">
							<?php echo $i; ?>
						</button>
					</li>


				</form>
    <?php }?>
         </div>
			 
   </div>
			
			<div class="product-list mb-3 mt-5">
        <div class="product_title border-bottom">
            <strong class ="bg-white text-back"><h1>Oppo</h1></strong>
         </div>
         <div class="product_list-s py-3">
            <div class="row">
				<?php
				if(isset($_POST['page2'])){
					$page2 = $_POST['trang2'];
				}else { $page2 = '';}
					
				if($page2==''|| $page2 ==1){
					$begin2 = 0;
				}else {$begin2 = ($page2 * 4)-4;}
            $sqlpage = "SELECT * FROM sanpham WHERE ten LIKE '%oppo%' AND soluong > 0";
			$sql = "SELECT * FROM sanpham WHERE ten LIKE '%oppo%' AND soluong > 0 LIMIT $begin2,4";
            $check = mysqli_query($conn, $sql);
			$max=0;
            while ($r = mysqli_fetch_assoc($check) ) {
				if ($max >= 12) {
						break;
					}
					$max++;
            ?>
                <div class="col-md-3">
                    <a href="KH-TTCHITIETSP.php?spid=<?php echo $r['id'];?>"><img src="../image/<?php echo $r['anh']; ?>" width="150" alt="Image"></a>
                        <h6 ><?php echo $r['ten'];?></h6>
                        <h5 class="red-text"><?php echo number_format($r['giaban'], 0, ',', '.') . " VNĐ";?></h5>
				</div>
				<?php } ?>
            </div>
			  <?php $sqltrang = mysqli_query($conn,$sqlpage);
			$rowcount = mysqli_num_rows($sqltrang);		
			$trang = ceil($rowcount/4);
		?>
		<ul class="pagination justify-content-center" >
			<?php for($i=1;$i<=$trang;$i++){?>
			<form method="post">
				<input type="hidden" name="trang2" value="<?php echo $i?>">
					<li class="page-item <?php echo ($i == $page2) ? 'active' : ''; ?>">
						<button class="page-link" type="submit" name="page2" value="<?php echo $i; ?>">
							<?php echo $i; ?>
						</button>
					</li>


				</form>
    <?php }?>
         </div>
   </div>
		
    
   
   
		
			

    </section>
    <footer class="site-footer mobile--hidden">
    <div class="container">
        <div class="site-footer__inner">
            <div class="site-footer__sidebar">
                <div>
                    <h4 class="site-footer__title">
                        BestShop lắng nghe bạn!
                    </h4>
                    <p class="site-footer__description" style="margin-bottom: 30px">
                        Chúng tôi luôn trân trọng và mong đợi nhận được mọi ý kiến đóng góp từ
                        khách hàng để có thể nâng cấp trải nghiệm dịch vụ và sản phẩm tốt hơn nữa.
                    </p>
                    <a href="/" class="site-footer__btn" target="_blank">
                        Đóng góp ý kiến
                    </a>
                </div>
            </div>
            <div class="site-footer__menu">
                <div class="footer-menu">
                    <div class="footer-menu__item">
                        <h4 class="footer-menu__title mb-3">Chính sách</h4>
                        <ul>
                            <li><a href="/">Chính sách đổi trả 60 ngày</a></li>
                            <li><a href="/">Chính sách khuyến mãi</a></li>
                            <li><a href="/">Chính sách bảo mật</a></li>
                            <li><a href="/">Chính sách giao hàng</a></li>
                        </ul>   
                    </div>
                    <div class="footer-menu__item">
                        <h4 class="footer-menu__title">Chăm sóc khách hàng</h4>
                        <ul>
                            <li><a href="/">Trải nghiệm mua sắm 100% hài lòng</a></li>
                            <li><a href="/">Hỏi đáp - FAQs</a></li>
                        </ul>
                    </div>
                    <div class="footer-menu__item">
                        <h4 class="footer-menu__title">Về BestShop</h4>
                        <ul>
                            <li><a href="/">DVKH xuất sắc</a></li>
                            <li><a href="/"> Câu chuyện về BestShop</a></li>
                            <li><a href="/">Nhà máy</a></li>
                            <li><a href="/">Care & Share</a></li>
                        </ul>
                    </div>
                    <div class="footer-menu__item">
                        <h4 class="footer-menu__title">Địa chỉ liên hệ</h4>
                        <p class="footer-menu__desciption"><u> HN: </u> TP Hà Nội</p>
                    </div>
                </div>
            </div>
        </div>     
    </div>
</footer>
</div>
</div>
<div class="voucher-bottom-backdrop"></div>
			<!-- Modal -->

<script>
            $(document).ready(function() {
              $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
                nav : false,
                dots: false,
                responsiveClass: true,
                responsive: {
                  0: {
                    items: 4,
                    nav: true
                  },
                  600: {
                    items: 6,
                  },
                  1000: {
                    items: 8,
                    loop: false,
                    margin: 20
                  }
                }
              })
            })
          </script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</html>
