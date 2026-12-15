<?php
// 1. CẤU HÌNH & AUTOLOAD
include "config/config.php";
spl_autoload_register(function($c) { include "classes/$c.class.php"; });

$bookApp = new Book();
$msg = "";

// 2. XỬ LÝ HÀNH ĐỘNG (XÓA / THÊM)
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    try {
        $bookApp->delete($_GET['id']);
        header("Location: index.php"); exit;
    } catch (Exception $e) {
        $msg = "<div class='error'>Không xóa được! Sách đang có ràng buộc dữ liệu.</div>";
    }
}

if (isset($_POST['sm'])) {
    try {
        $bookApp->add($_POST['book_id'], $_POST['book_name'], $_POST['price'], $_POST['description'], $_POST['pub_id'], $_POST['cat_id']);
        $msg = "<div class='success'>Thêm sách thành công!</div>";
    } catch (Exception $e) {
        $msg = "<div class='error'>Lỗi thêm: " . $e->getMessage() . "</div>";
    }
}

// 3. LOGIC PHÂN TRANG (PAGINATION)
// ---------------------------------------------------------
$limit = 5; // Số sách hiển thị trên 1 trang (Bạn có thể sửa số này)

// Lấy trang hiện tại từ URL (ví dụ: index.php?page=2)
$current_page = isset($_GET['page']) ? $_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;

// Tính vị trí bắt đầu lấy trong CSDL (OFFSET)
// Công thức: (Trang hiện tại - 1) * Số lượng 1 trang
$start = ($current_page - 1) * $limit;

// Lấy danh sách sách cho trang hiện tại
$listBooks = $bookApp->getPage($start, $limit);

// Tính tổng số trang để vẽ nút
$total_records = $bookApp->countAll();
$total_pages = ceil($total_records / $limit); // Hàm ceil làm tròn lên
// ---------------------------------------------------------

// Lấy dữ liệu cho dropdown
$listPubs = $bookApp->getPublishers();
$listCats = $bookApp->getCategories();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sách - Phân trang</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #007bff; color: white; }
        
        .error { color: red; background: #ffe6e6; padding: 10px; margin-bottom: 10px; }
        .success { color: green; background: #e6ffe6; padding: 10px; margin-bottom: 10px; }

        /* CSS CHO THANH PHÂN TRANG */
        .pagination { margin-top: 20px; text-align: center; }
        .pagination a {
            display: inline-block; padding: 8px 16px; margin: 0 4px;
            border: 1px solid #ddd; text-decoration: none; color: black;
            background-color: #f9f9f9; border-radius: 4px;
        }
        .pagination a.active {
            background-color: #007bff; color: white; border: 1px solid #007bff;
        }
        .pagination a:hover:not(.active) { background-color: #ddd; }
    </style>
</head>
<body>

<h2>Quản lý Sách (Lab 8.5.2 - Phân trang)</h2>
<?php echo $msg; ?>

<div style="background:#eee; padding:15px; border-radius:5px;">
    <h3>Thêm Sách Mới</h3>
    <form method="post">
        Mã: <input type="text" name="book_id" required style="width:80px">
        Tên: <input type="text" name="book_name" required>
        Giá: <input type="text" name="price" style="width:80px">
        <br><br>
        NXB: 
        <select name="pub_id">
            <?php foreach($listPubs as $p) echo "<option value='{$p['pub_id']}'>{$p['pub_name']}</option>"; ?>
        </select>
        Loại: 
        <select name="cat_id">
            <?php foreach($listCats as $c) echo "<option value='{$c['cat_id']}'>{$c['cat_name']}</option>"; ?>
        </select>
        
        <input type="submit" name="sm" value="Thêm Sách" style="background:#28a745; color:white; border:none; padding:5px 15px; cursor:pointer;">
    </form>
</div>

<h3>Danh sách Sách (Trang <?php echo $current_page; ?> / <?php echo $total_pages; ?>)</h3>
<table>
    <tr>
        <th>Mã</th>
        <th>Tên sách</th>
        <th>Giá</th>
        <th>NXB</th>
        <th>Thao tác</th>
    </tr>
    <?php foreach($listBooks as $row): ?>
    <tr>
        <td><?php echo $row['book_id']; ?></td>
        <td><?php echo $row['book_name']; ?></td>
        <td><?php echo number_format($row['price']); ?> đ</td>
        <td><?php echo $row['pub_id']; ?></td>
        <td>
            <a href="?action=delete&id=<?php echo $row['book_id']; ?>" onclick="return confirm('Xóa nhé?')" style="color:red">Xóa</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="pagination">
    <?php 
    // Nút Về Trước (Prev)
    if ($current_page > 1) {
        $prev = $current_page - 1;
        echo "<a href='?page=$prev'>&laquo; Trước</a>";
    }

    // Các nút số trang: 1, 2, 3...
    for ($i = 1; $i <= $total_pages; $i++) {
        $active = ($i == $current_page) ? 'class="active"' : '';
        echo "<a href='?page=$i' $active>$i</a>";
    }

    // Nút Tiếp Theo (Next)
    if ($current_page < $total_pages) {
        $next = $current_page + 1;
        echo "<a href='?page=$next'>Sau &raquo;</a>";
    }
    ?>
</div>

</body>
</html>