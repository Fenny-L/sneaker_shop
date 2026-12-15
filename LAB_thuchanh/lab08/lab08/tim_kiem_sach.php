<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm sách</title>
    <style>
        body { font-family: sans-serif; width: 800px; margin: 0 auto; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        td, th { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
        .form-search { margin: 20px 0; padding: 10px; background: #eee; }
        img { width: 50px; }
    </style>
</head>
<body>

    <h2>Chức năng tìm kiếm sách</h2>

    <div class="form-search">
        <form action="" method="get">
            Nhập tên sách: 
            <input type="text" name="keyword" value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>" placeholder="Ví dụ: PHP, Excel...">
            <input type="submit" value="Tìm kiếm">
        </form>
    </div>

    <?php
    // 2. Kết nối CSDL (Giống Lab 8_1)
    try {
        $pdh = new PDO("mysql:host=localhost; dbname=bookstore", "root", "");
        $pdh->query("set names 'utf8'");
    } catch(Exception $e) {
        echo "Lỗi kết nối: " . $e->getMessage(); exit;
    }

    // 3. Xử lý tìm kiếm dựa trên Lab 8_2 (Prepared Statement)
    $data = []; // Mảng chứa kết quả
    if (isset($_GET['keyword'])) 
    {
        $kw = $_GET['keyword'];
        
        // SQL sử dụng tham số đặt chỗ (:ten) để bảo mật
        $sql = "SELECT * FROM book WHERE book_name LIKE :ten";
        
        $stm = $pdh->prepare($sql);
        
        // Truyền tham số với ký tự đại diện % để tìm gần đúng
        // Ví dụ: nhập "a" -> tìm "%a%" (chứa chữ a)
        $stm->bindValue(":ten", "%$kw%"); 
        
        $stm->execute();
        $data = $stm->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<div>Tìm thấy <b>" . $stm->rowCount() . "</b> cuốn sách phù hợp.</div>";
    }
    ?>

    <?php if (!empty($data)) { ?>
        <table>
            <tr>
                <th>Mã sách</th>
                <th>Tên sách</th>
                <th>Giá</th>
                <th>Mô tả</th>
                <th>Hình</th>
            </tr>
            <?php foreach($data as $row) { ?>
                <tr>
                    <td><?php echo $row['book_id']; ?></td>
                    <td><?php echo $row['book_name']; ?></td>
                    <td><?php echo number_format($row['price']); ?> đ</td>
                    <td><?php echo $row['description']; ?></td>
                    <td><img src="image/book/<?php echo $row['img']; ?>" alt="Book cover"></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>

</body>
</html>