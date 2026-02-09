<?php
// --- 1. การเชื่อมต่อฐานข้อมูล (Database Connection) ---
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "lanemai"; // ชื่อฐานข้อมูลตามรูปของคุณ

$conn = mysqli_connect($host, $user, $pass, $dbname);
mysqli_set_charset($conn, "utf8");

if (!$conn) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . mysqli_connect_error());
}

// --- 2. ส่วนการประมวลผลการสั่งอาหาร (Logic) ---
$message = "";
if (isset($_POST['confirm_order'])) {
    $menu_id = $_POST['menu_id'];
    $table_id = $_POST['table_id']; // รับค่าจากฟอร์มเลือกโต๊ะ
    $order_date = date('Y-m-d H:i:s');
    
    // ดึงราคาสินค้ามาบันทึก
    $res_price = mysqli_query($conn, "SELECT menu_price FROM tb_menu WHERE menu_id = '$menu_id'");
    $price_data = mysqli_fetch_assoc($res_price);
    $total_price = $price_data['menu_price'];

    // บันทึกลงตาราง tb_order (อ้างอิงตามโครงสร้างในรูปของคุณ)
    $sql_order = "INSERT INTO tb_order (table_id, order_date, total_price, order_status) 
                  VALUES ('$table_id', '$order_date', '$total_price', '1')";
    
    if (mysqli_query($conn, $sql_order)) {
        $message = "<div class='alert alert-success'>สั่งอาหารสำเร็จ! ออเดอร์กำลังส่งไปที่ครัว</div>";
    } else {
        $message = "<div class='alert alert-danger'>เกิดข้อผิดพลาด: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านก๋วยเตี๋ยวละไม - ระบบสั่งอาหาร</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .menu-card { transition: transform 0.2s; cursor: pointer; }
        .menu-card:hover { transform: scale(1.03); }
        .hero-section { background: #ff4d4d; color: white; padding: 40px 0; }
    </style>
</head>
<body class="bg-light">

<div class="hero-section text-center">
    <h1>🍜 ร้านก๋วยเตี๋ยวละไม</h1>
    <p>เลือกเมนูที่คุณชอบ แล้วเลือกโต๊ะเพื่อสั่งอาหารได้เลย!</p>
</div>

<div class="container my-5">
    <?php echo $message; ?>

    <div class="row">
        <div class="col-lg-8">
            <h3 class="mb-4">รายการเมนู</h3>
            <div class="row">
                <?php
                $sql_menu = "SELECT * FROM tb_menu";
                $result = mysqli_query($conn, $sql_menu);
                while($menu = mysqli_fetch_assoc($result)):
                ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm menu-card">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $menu['menu_name']; ?></h5>
                            <p class="text-danger fw-bold h5"><?php echo number_format($menu['menu_price'], 2); ?> บาท</p>
                            
                            <form method="POST">
                                <input type="hidden" name="menu_id" value="<?php echo $menu['menu_id']; ?>">
                                <div class="mb-3">
                                    <label class="form-label small">เลือกโต๊ะที่นั่ง:</label>
                                    <select name="table_id" class="form-select form-select-sm" required>
                                        <option value="">-- เลือกโต๊ะ --</option>
                                        <?php
                                        $sql_table = "SELECT * FROM tb_table WHERE table_status = 1"; // 1 อาจจะแปลว่าโต๊ะว่าง
                                        $res_table = mysqli_query($conn, $sql_table);
                                        while($table = mysqli_fetch_assoc($res_table)){
                                            echo "<option value='{$table['table_id']}'>โต๊ะที่ {$table['table_id']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <button type="submit" name="confirm_order" class="btn btn-warning w-100">สั่งอาหาร</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h4 class="card-title">ข้อมูลร้าน</h4>
                    <hr>
                    <?php
                    $sql_shop = "SELECT * FROM tb_shop LIMIT 1";
                    $res_shop = mysqli_query($conn, $sql_shop);
                    $shop = mysqli_fetch_assoc($res_shop);
                    if($shop):
                    ?>
                        <p><strong>ชื่อร้าน:</strong> <?php echo $shop['shop_name']; ?></p>
                        <p><strong>ที่อยู่:</strong> <?php echo $shop['shop_address']; ?> จ.<?php echo $shop['shop_provice']; ?></p>
                        <p><strong>เบอร์โทร:</strong> <?php echo $shop['shop_telephone']; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-4 text-muted">
    &copy; 2026 ระบบจัดการร้านก๋วยเตี๋ยวละไม
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>