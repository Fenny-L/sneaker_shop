<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ thống quản trị - Lab 9.4.2</title>
    <style>
        body { font-family: sans-serif; }
        nav ul { list-style-type: none; padding: 0; background-color: #f4f4f4; border-bottom: 1px solid #ccc; }
        nav ul li { display: inline-block; padding: 10px 15px; }
        nav ul li a { text-decoration: none; color: #333; font-weight: bold; }
        nav ul li a:hover { color: #007bff; }
        .main-content { padding: 20px; min-height: 400px; }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <h2>BOOKSTORE</h2>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Trang chủ</a></li>

                <li><a href="index.php?mod=book&act=category">Loại sách</a></li>
                <li><a href="index.php?mod=book&act=publisher">Nhà xuất bản</a></li>
                <li><a href="index.php?mod=book&act=listing">Sách</a></li>

                <li><a href="index.php?mod=order&act=listing">Đơn hàng</a></li>

                <li><a href="index.php?mod=user&act=listing">Người dùng</a></li>

                <li><a href="index.php?mod=news&act=listing">Tin tức</a></li>
            </ul>
        </nav>
    </header>
    <hr>