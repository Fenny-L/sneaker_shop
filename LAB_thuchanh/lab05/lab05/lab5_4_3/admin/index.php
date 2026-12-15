<?php
// Định nghĩa thư mục gốc của admin
define('ROOT', dirname(__FILE__) );
// (Bạn có thể thêm code kiểm tra đăng nhập ở đây)
// session_start();
// if (!isset($_SESSION['admin_user'])) {
//     header("Location: login.php");
//     exit;
// }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Trang Quản Trị (Admin)</title>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; }
        #wrapper { display: flex; }
        #menu { width: 20%; background: #f0f0f0; padding: 15px; min-height: 400px; }
        #content { width: 80%; padding: 15px; }
        #header { background: #333; color: white; padding: 10px; text-align: center; }
    </style>
</head>
<body>
    
    <div id="header">
        <h1>Bảng điều khiển Admin</h1>
    </div>
    <div id="wrapper">
        <div id="menu">
            <?php
            // Tải menu riêng của admin
            include "include/menu.php";
            ?>
        </div>
        
        <div id="content">
            <?php
            // Tải bộ điều hướng, quyết định nội dung nào sẽ hiển thị
            include "admin.php";
            ?>
        </div>
    </div>

</body>
</html>