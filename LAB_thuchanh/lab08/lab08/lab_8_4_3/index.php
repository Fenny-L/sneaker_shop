<?php
// 1. Nhúng file cấu hình
include "config/config.php";

// 2. Hàm tự động load class (Autoload)
// Khi code gọi new Book(), nó tự tìm file classes/Book.class.php để include
spl_autoload_register(function($class_name) {
    include "classes/" . $class_name . ".class.php";
});

// 3. Khởi tạo đối tượng Book
$bookApp = new Book();
$msg = "";

// --- XỬ LÝ: XÓA ---
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    try {
        $bookApp->delete($_GET['id']);
        header("Location: index.php"); // Load lại trang để xóa sạch URL
        exit;
    } catch (Exception $e) {
        $msg = "<div style='color:red; margin:10px 0;'>Không thể xóa! Sách này đang có trong đơn hàng.</div>";
    }
}

// --- XỬ LÝ: THÊM ---
if (isset($_POST['sm'])) {
    try {
        $bookApp->add(
            $_POST['book_id'], $_POST['book_name'], $_POST['price'], 
            $_POST['description'], $_POST['pub_id'], $_POST['cat_id']
        );
        $msg = "<div style='color:green; margin:10px 0;'>Thêm sách thành công!</div>";
    } catch (Exception $e) {
        $msg = "<div style='color:red; margin:10px 0;'>Lỗi thêm: " . $e->getMessage() . "</div>";
    }
}

// --- LẤY DỮ LIỆU ĐỂ HIỂN THỊ ---
$listBooks = $bookApp->getAll();
$listPubs  = $bookApp->getPublishers();
$listCats  = $bookApp->getCategories();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sách (OOP)</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        td, th { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #007bff; color: #fff; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        input, select, textarea { width: 100%; padding: 5px; margin: 5px 0; box-sizing: border-box; }
        .btn-submit { background: #28a745; color: white; padding: 10px; border: none; cursor: pointer; width: 100%; }
        .btn-submit:hover { background: #218838; }
    </style>
</head>
<body>

<h2>Quản lý Sách (Mô hình OOP - Lab 8.4.3)</h2>
<?php echo $msg; ?>

<div style="background:#f9f9f9; padding:20px; border:1px solid #ccc;">
    <h3>Thêm Sách Mới</h3>
    <form method="post">
        <table>
            <tr>
                <td width="150">Mã sách:</td>
                <td><input type="text" name="book_id" required placeholder="VD: B100"></td>
            </tr>
            <tr>
                <td>Tên sách:</td>
                <td><input type="text" name="book_name" required></td>
            </tr>
            <tr>
                <td>Giá:</td>
                <td><input type="number" name="price" value="0"></td>
            </tr>
            <tr>
                <td>Mô tả:</td>
                <td><textarea name="description" rows="2"></textarea></td>
            </tr>
            <tr>
                <td>Nhà Xuất Bản:</td>
                <td>
                    <select name="pub_id">
                        <?php foreach($listPubs as $p): ?>
                            <option value="<?php echo $p['pub_id'] ?>"><?php echo $p['pub_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Loại Sách:</td>
                <td>
                    <select name="cat_id">
                        <?php foreach($listCats as $c): ?>
                            <option value="<?php echo $c['cat_id'] ?>"><?php echo $c['cat_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2"><button type="submit" name="sm" class="btn-submit">Lưu Sách</button></td>
            </tr>
        </table>
    </form>
</div>

<h3>Danh sách Sách</h3>
<table>
    <tr>
        <th>Mã</th>
        <th>Tên sách</th>
        <th>Giá</th>
        <th>Mã NXB</th>
        <th>Mã Loại</th>
        <th>Hành động</th>
    </tr>
    <?php foreach($listBooks as $row): ?>
    <tr>
        <td><?php echo $row['book_id'] ?></td>
        <td><?php echo $row['book_name'] ?></td>
        <td><?php echo number_format($row['price']) ?> đ</td>
        <td><?php echo $row['pub_id'] ?></td>
        <td><?php echo $row['cat_id'] ?></td>
        <td>
            <a href="?action=delete&id=<?php echo $row['book_id'] ?>" 
               onclick="return confirm('Bạn chắc chắn muốn xóa sách này?');" 
               style="color:red; font-weight:bold; text-decoration:none;">
               [Xóa]
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>