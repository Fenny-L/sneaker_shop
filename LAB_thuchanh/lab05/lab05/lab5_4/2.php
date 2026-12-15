<!DOCTYPE html>
<html>
<head>
    <title>Trang 2 - Chi tiết sản phẩm</title>
    <meta charset="utf-8">
</head>
<body>

    <h2>Chi tiết sản phẩm</h2>

    <?php
    // 1. Kiểm tra xem 'id' có tồn tại trên URL không
    if (isset($_GET['id'])) {
        
        // 2. Lấy giá trị của 'id' từ URL
        $id_nhan_duoc = $_GET['id'];
        
        // 3. In giá trị đó ra màn hình
        echo "Bạn đã chọn sản phẩm có ID là: <strong>" . htmlspecialchars($id_nhan_duoc) . "</strong>";
        
    } else {
        // Thông báo nếu không có id nào được gửi
        echo "Không có ID sản phẩm nào được chọn.";
    }
    ?>
    
    <br><br>
    <a href="1.php">Quay lại trang danh sách</a>

</body>
</html>