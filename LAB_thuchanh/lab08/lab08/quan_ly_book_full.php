<?php
// 1. KẾT NỐI CSDL
try {
    $pdh = new PDO("mysql:host=localhost; dbname=bookstore", "root", "");
    $pdh->query("set names 'utf8'");
    $pdh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Bật chế độ báo lỗi chi tiết
} catch(Exception $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}

// 2. XỬ LÝ XÓA (Nằm đầu file để xử lý trước khi hiện HTML)
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    try {
        $stmt = $pdh->prepare("DELETE FROM book WHERE book_id = :id");
        $stmt->execute([':id' => $_GET['id']]);
        // Xóa xong chuyển trang về chính nó để làm sạch URL
        header("Location: " . $_SERVER['PHP_SELF']); 
        exit;
    } catch (Exception $e) {
        $msg = "<div class='error'>Không thể xóa sách này! Có thể do ràng buộc dữ liệu.</div>";
    }
}

// 3. XỬ LÝ THÊM MỚI (INSERT)
$msg = "";
if (isset($_POST["sm"])) {
    try {
        $sql = "INSERT INTO book(book_id, book_name, price, description, pub_id, cat_id) 
                VALUES(:id, :name, :price, :desc, :pub, :cat)";
        
        $arr = array(
            ":id"    => $_POST["book_id"],
            ":name"  => $_POST["book_name"],
            ":price" => $_POST["price"],
            ":desc"  => $_POST["description"],
            ":pub"   => $_POST["pub_id"], // Lấy từ dropdown
            ":cat"   => $_POST["cat_id"]  // Lấy từ dropdown
        );

        $stm = $pdh->prepare($sql);
        $stm->execute($arr);
        $msg = "<div class='success'>Đã thêm thành công cuốn sách: " . $_POST["book_name"] . "</div>";
    } catch (Exception $e) {
        // Bắt lỗi trùng mã hoặc lỗi khác
        $msg = "<div class='error'>Lỗi thêm sách: " . $e->getMessage() . "</div>";
    }
}

// 4. LẤY DỮ LIỆU ĐỔ VÀO DROPDOWN (Để tránh lỗi Foreign Key)
// Lấy danh sách NXB
$stmt_pub = $pdh->prepare("SELECT * FROM publisher");
$stmt_pub->execute();
$publishers = $stmt_pub->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách Loại sách
$stmt_cat = $pdh->prepare("SELECT * FROM category");
$stmt_cat->execute();
$categories = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);

// 5. LẤY DANH SÁCH SÁCH ĐỂ HIỂN THỊ
$stmt_book = $pdh->prepare("SELECT * FROM book");
$stmt_book->execute();
$books = $stmt_book->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sách Full</title>
    <style>
        body { font-family: Arial, sans-serif; width: 900px; margin: 20px auto; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        td, th { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        
        /* Form styling */
        .form-container { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        input[type="text"], textarea, select { width: 100%; padding: 8px; margin: 5px 0; display: inline-block; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        input[type="submit"] { width: 100%; background-color: #4CAF50; color: white; padding: 14px 20px; margin: 8px 0; border: none; border-radius: 4px; cursor: pointer; }
        input[type="submit"]:hover { background-color: #45a049; }

        /* Message styling */
        .error { color: red; background: #ffe6e6; padding: 10px; margin-bottom: 10px; border: 1px solid red; }
        .success { color: green; background: #e6ffe6; padding: 10px; margin-bottom: 10px; border: 1px solid green; }
        
        a.btn-del { color: red; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Chương trình Quản lý Sách (All-in-One)</h2>

    <?php echo $msg; ?>

    <div class="form-container">
        <h3>Thêm Sách Mới</h3>
        <form action="" method="post">
            <table>
                <tr>
                    <td width="150">Mã sách:</td>
                    <td><input type="text" name="book_id" placeholder="Ví dụ: B01" required /></td>
                </tr>
                <tr>
                    <td>Tên sách:</td>
                    <td><input type="text" name="book_name" required /></td>
                </tr>
                <tr>
                    <td>Giá bán:</td>
                    <td><input type="text" name="price" value="0" /></td>
                </tr>
                <tr>
                    <td>Mô tả:</td>
                    <td><textarea name="description" rows="2"></textarea></td>
                </tr>
                
                <tr>
                    <td>Nhà Xuất Bản:</td>
                    <td>
                        <select name="pub_id">
                            <?php foreach($publishers as $pub): ?>
                                <option value="<?php echo $pub['pub_id']; ?>">
                                    <?php echo $pub['pub_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>Loại Sách:</td>
                    <td>
                        <select name="cat_id">
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['cat_id']; ?>">
                                    <?php echo $cat['cat_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td colspan="2"><input type="submit" name="sm" value="Lưu Sách" /></td>
                </tr>
            </table>
        </form>
    </div>

    <h3>Danh sách Sách hiện có</h3>
    <table>
        <tr>
            <th>Mã</th>
            <th>Tên sách</th>
            <th>Giá</th>
            <th>Mã NXB</th>
            <th>Mã Loại</th>
            <th>Thao tác</th>
        </tr>
        <?php foreach($books as $row): ?>
        <tr>
            <td><?php echo $row['book_id']; ?></td>
            <td><?php echo $row['book_name']; ?></td>
            <td><?php echo number_format($row['price']); ?> đ</td>
            <td><?php echo $row['pub_id']; ?></td>
            <td><?php echo $row['cat_id']; ?></td>
            <td>
                <a href="?action=delete&id=<?php echo $row['book_id']; ?>" 
                   class="btn-del"
                   onclick="return confirm('Bạn chắc chắn muốn xóa sách: <?php echo $row['book_name']; ?>?');">
                   [Xóa]
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>