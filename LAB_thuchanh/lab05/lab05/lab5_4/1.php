<!DOCTYPE html>
<html>
<head>
    <title>Trang 1 - Danh sách sản phẩm</title>
    <meta charset="utf-8">
</head>
<body>

    <h2>Chọn một sản phẩm:</h2>

    <?php
    // 1. Khởi tạo mảng
    $arr = array();
    $r = array("id"=>1, "name"=>"Product1");
    $arr[] = $r;
    $r = array("id"=>2, "name"=>"Product2");
    $arr[] = $r;
    $r = array("id"=>3, "name"=>"Product3");
    $arr[] = $r;
    $r = array("id"=>4, "name"=>"Product4");
    $arr[] = $r;

    // 2. Dùng vòng lặp để in ra các liên kết
    foreach ($arr as $product) {
        
        // Lấy id và name từ mảng con
        $id = $product['id'];
        $name = $product['name'];
        
        // 3. In ra thẻ <a>
        // - href trỏ đến 2.php
        // - Truyền id qua URL bằng QueryString: ?id=GIA_TRI_ID
        // - Text hiển thị là $name
        echo "<a href='2.php?id=$id'>$name</a><br>";
    }
    ?>

</body>
</html>