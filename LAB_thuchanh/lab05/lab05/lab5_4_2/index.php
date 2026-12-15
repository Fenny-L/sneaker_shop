<?php
// ---- PHẦN 1: XỬ LÝ DỮ LIỆU ĐÃ GỬI LÊN ----

// Chúng ta sẽ lấy các giá trị từ $_GET.
// Nếu chưa có (lần đầu tải trang), ta gán giá trị mặc định.
// Đây cũng là kỹ thuật để làm "sticky form" (form tự nhớ giá trị đã nhập).

// 1. Lấy tên sản phẩm:
$ten_sp = isset($_GET['ten_san_pham']) ? $_GET['ten_san_pham'] : "";

// 2. Lấy cách tìm (mặc định là 'gần đúng' nếu chưa chọn)
$cach_tim = isset($_GET['cach_tim']) ? $_GET['cach_tim'] : "gan_dung";

// 3. Lấy loại sản phẩm (mặc định là 'tất cả' nếu chưa chọn)
$loai_sp = isset($_GET['loai_sp']) ? $_GET['loai_sp'] : "tatca";

// Biến để lưu kết quả HTML
$ket_qua_html = "";

// Chỉ xử lý và in kết quả NẾU người dùng đã nhấn nút "Tìm kiếm"
// (Chúng ta kiểm tra bằng cách xem 'submit_search' có tồn tại trên URL không)
if (isset($_GET['submit_search'])) {
    
    $ket_qua_html .= "<h3>Thông tin bạn đã nhập:</h3>";
    
    // In Tên sản phẩm
    $ket_qua_html .= "Tên sản phẩm: " . htmlspecialchars($ten_sp) . "<br>";
    
    // In Cách tìm
    if ($cach_tim == "gan_dung") {
        $ket_qua_html .= "Cách tìm: Gần đúng<br>";
    } elseif ($cach_tim == "chinh_xac") {
        $ket_qua_html .= "Cách tìm: Chính xác<br>";
    }
    
    // In Loại sản phẩm (chỉ in nếu không phải "tatca")
    if ($loai_sp != "tatca") {
        // Chuyển "loai_1" thành "Loại 1" cho đẹp
        $ten_loai = str_replace("_", " ", $loai_sp); // "loai 1"
        $ten_loai = ucfirst($ten_loai); // "Loai 1"
        
        $ket_qua_html .= "Loại sản phẩm: " . htmlspecialchars($ten_loai) . "<br>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tìm kiếm sản phẩm</title>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; }
        form { border: 1px solid #ccc; padding: 15px; border-radius: 5px; background: #f9f9f9; }
        input[type="submit"] { background: #007bff; color: white; border: none; padding: 8px 12px; cursor: pointer; }
        input[type="submit"]:hover { background: #0056b3; }
        hr { margin-top: 20px; }
    </style>
</head>
<body>

    <h2>Form tìm kiếm sản phẩm</h2>

    <form action="" method="get">
        
        <label>Nhập tên sản phẩm:</label>
        <input type="text" name="ten_san_pham" value="<?php echo htmlspecialchars($ten_sp); ?>">
        <br><br>
        
        <label>Cách tìm:</label>
        <input type="radio" name="cach_tim" value="gan_dung" <?php if ($cach_tim == 'gan_dung') echo 'checked'; ?>> Gần đúng
        <input type="radio" name="cach_tim" value="chinh_xac" <?php if ($cach_tim == 'chinh_xac') echo 'checked'; ?>> Chính xác
        <br><br>
        
        <label>Loại sản phẩm:</label>
        <select name="loai_sp">
            <option value="tatca" <?php if ($loai_sp == 'tatca') echo 'selected'; ?>>Tất cả</option>
            <option value="loai_1" <?php if ($loai_sp == 'loai_1') echo 'selected'; ?>>Loại 1</option>
            <option value="loai_2" <?php if ($loai_sp == 'loai_2') echo 'selected'; ?>>Loại 2</option>
            <option value="loai_3" <?php if ($loai_sp == 'loai_3') echo 'selected'; ?>>Loại 3</option>
        </select>
        <br><br>
        
        <input type="submit" name="submit_search" value="Tìm kiếm">
        
    </form>

    <hr>

    <?php
    // In ra kết quả đã xử lý ở PHẦN 1
    if ($ket_qua_html != "") {
        echo $ket_qua_html;
    }
    ?>

</body>
</html>