<?php
// Bảo mật: Đảm bảo file này chỉ được include từ index.php
if (!defined('ROOT')) {
    echo "Bạn không có quyền truy cập trang này!";
    exit;
}

// 1. Lấy tham số 'mod' (module) và 'ac' (action) từ URL
$mod = isset($_GET['mod']) ? $_GET['mod'] : "dashboard";
$ac = isset($_GET['ac']) ? $_GET['ac'] : "index"; // Action mặc định là 'index' hoặc 'list'

// 2. Đặt đường dẫn mặc định
// (Trang chủ admin: Bảng điều khiển)
$path = ROOT . "/module/dashboard/index.php";

// 3. Điều hướng dựa trên 'mod'
switch ($mod) {
    case "product":
        // Nếu mod là 'product', chúng ta xem tiếp 'ac'
        switch ($ac) {
            case "add":
                $path = ROOT . "/module/product/add.php";
                break;
            case "edit":
                $path = ROOT . "/module/product/edit.php";
                break;
            case "list":
            default: // Mặc định của product là list
                $path = ROOT . "/module/product/list.php";
                break;
        }
        break; // Hết 'product'
        
    case "user":
        // Nếu mod là 'user', chúng ta xem tiếp 'ac'
        switch ($ac) {
            case "add":
                $path = ROOT . "/module/user/add.php";
                break;
            case "list":
            default: // Mặc định của user là list
                $path = ROOT . "/module/user/list.php";
                break;
        }
        break; // Hết 'user'
        
    case "dashboard":
    default:
        // Mặc định (nếu không có mod) là trang dashboard
        $path = ROOT . "/module/dashboard/index.php";
        break;
}

// 4. Kiểm tra file có tồn tại không trước khi include
if (file_exists($path)) {
    include $path;
} else {
    // Nếu file không tồn tại, hiển thị trang lỗi 404
    echo "<h2>Lỗi 404: Không tìm thấy chức năng</h2>";
    echo "Đường dẫn không tồn tại: $path";
}
?>