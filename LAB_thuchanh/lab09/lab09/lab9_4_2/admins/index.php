<?php
session_start();

// --- SỬA LẠI ĐOẠN NÀY ---
// Vì thư mục classes nằm cùng cấp với index.php nên dùng "classes/Db.php"
// (Bỏ dấu ../ đi)
if (file_exists("classes/Db.php")) {
    include("classes/Db.php");
} else {
    // Thử fallback trường hợp máy tính cấu hình đường dẫn khác
    die("LỖI: Không tìm thấy file classes/Db.php. Hãy kiểm tra lại cấu trúc thư mục!");
}
// -------------------------

// Các phần dưới giữ nguyên
if (file_exists("includes/header.php")) {
    include("includes/header.php");
}

$mod = isset($_GET['mod']) ? $_GET['mod'] : 'home';
$act = isset($_GET['act']) ? $_GET['act'] : 'main';

$path = "modules/{$mod}/{$act}.php";

echo "<div class='main-content' style='padding: 20px; min-height: 400px;'>";
    
    if (file_exists($path)) {
        include($path);
    } else {
        if ($mod == 'home') {
            echo "<h2>Chào mừng đến với trang quản trị Admin</h2>";
            echo "<p>Vui lòng chọn chức năng trên menu.</p>";
        } else {
            echo "<h3 style='color:red'>Lỗi 404: Không tìm thấy chức năng này!</h3>";
        }
    }

echo "</div>";

if (file_exists("includes/footer.php")) {
    include("includes/footer.php");
}
?>