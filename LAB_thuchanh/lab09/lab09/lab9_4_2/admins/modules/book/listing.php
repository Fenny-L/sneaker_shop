<?php
$db = new Db();

// --- KHỞI TẠO BIẾN ---
$book_id = "";
$book_name = "";
$price = "";
$description = "";
$img = "";
$cat_id = "";
$pub_id = "";
$is_editing = false;
$message = "";

// Lấy danh sách Loại sách và NXB để đổ vào Dropdown
$cats = $db->selectQuery("SELECT * FROM category");
$pubs = $db->selectQuery("SELECT * FROM publisher");

// =================================================================================
// PHẦN 1: XỬ LÝ DATABASE
// =================================================================================

// 1. XỬ LÝ XÓA
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    $sql = "DELETE FROM book WHERE book_id = ?";
    $result = $db->updateQuery($sql, [$id_to_delete]);
    if ($result) {
        echo "<script>alert('Xóa sách thành công!'); window.location.href='index.php?mod=book&act=listing';</script>";
    }
}

// 2. XỬ LÝ FORM (THÊM / SỬA)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_id_input = $_POST['book_id'];
    $book_name_input = $_POST['book_name'];
    $price_input = $_POST['price'];
    $desc_input = $_POST['description'];
    $cat_id_input = $_POST['cat_id'];
    $pub_id_input = $_POST['pub_id'];
    $action_type = $_POST['action_type'];
    
    // Xử lý Upload ảnh
    $img_name = $_POST['current_img']; // Mặc định lấy ảnh cũ
    if (isset($_FILES['img']) && $_FILES['img']['name'] != "") {
        // Nếu có chọn ảnh mới
        $img_name = $_FILES['img']['name'];
        // Upload vào thư mục images/book/ (tùy cấu trúc của bạn, ở đây giả sử lưu ra ngoài admin)
        $target_dir = "../images/book/"; 
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true); // Tạo thư mục nếu chưa có
        move_uploaded_file($_FILES['img']['tmp_name'], $target_dir . $img_name);
    }

    if ($action_type == 'add') {
        // --- THÊM MỚI ---
        $check = $db->selectQuery("SELECT * FROM book WHERE book_id = '$book_id_input'");
        if (count($check) > 0) {
            $message = "<p style='color:red; font-weight:bold;'>Lỗi: Mã sách '$book_id_input' đã tồn tại!</p>";
        } else {
            $sql = "INSERT INTO book (book_id, book_name, description, price, img, pub_id, cat_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $db->updateQuery($sql, [$book_id_input, $book_name_input, $desc_input, $price_input, $img_name, $pub_id_input, $cat_id_input]);
            $message = "<p style='color:green; font-weight:bold;'>Thêm sách thành công!</p>";
        }
    } elseif ($action_type == 'edit') {
        // --- CẬP NHẬT ---
        $sql = "UPDATE book SET book_name=?, description=?, price=?, img=?, pub_id=?, cat_id=? WHERE book_id=?";
        $db->updateQuery($sql, [$book_name_input, $desc_input, $price_input, $img_name, $pub_id_input, $cat_id_input, $book_id_input]);
        $message = "<p style='color:green; font-weight:bold;'>Cập nhật sách thành công!</p>";
        
        // Reset form
        $book_id_input = ""; $book_name_input = ""; $price_input = ""; $desc_input = ""; $img_name = "";
    }
}

// 3. CHUẨN BỊ DỮ LIỆU ĐỂ SỬA
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    $sql = "SELECT * FROM book WHERE book_id = '$id_to_edit'";
    $rows = $db->selectQuery($sql);
    if (count($rows) > 0) {
        $r = $rows[0];
        $book_id = $r['book_id'];
        $book_name = $r['book_name'];
        $price = $r['price'];
        $description = $r['description'];
        $img = $r['img'];
        $cat_id = $r['cat_id'];
        $pub_id = $r['pub_id'];
        $is_editing = true;
    }
}

// =================================================================================
// PHẦN 2: HIỂN THỊ GIAO DIỆN
// =================================================================================

// Lấy danh sách sách kèm tên Loại và tên NXB (JOIN bảng)
$sql_list = "SELECT b.*, c.cat_name, p.pub_name 
             FROM book b 
             LEFT JOIN category c ON b.cat_id = c.cat_id 
             LEFT JOIN publisher p ON b.pub_id = p.pub_id 
             ORDER BY b.book_name ASC";
$list_books = $db->selectQuery($sql_list);
?>

<h3>Quản lý Sách (Books)</h3>
<?php echo $message; ?>

<div style="background: #eef2f5; padding: 15px; border: 1px solid #ccc; margin-bottom: 20px;">
    <h4 style="margin-top:0"><?php echo $is_editing ? "Chỉnh sửa thông tin Sách" : "Thêm Sách mới"; ?></h4>
    
    <form method="post" action="index.php?mod=book&act=listing" enctype="multipart/form-data">
        <input type="hidden" name="action_type" value="<?php echo $is_editing ? 'edit' : 'add'; ?>">
        <input type="hidden" name="current_img" value="<?php echo $img; ?>"> <table border="0" cellpadding="5" width="100%">
            <tr>
                <td width="15%">Mã sách:</td>
                <td>
                    <input type="text" name="book_id" value="<?php echo $book_id; ?>" required 
                           <?php echo $is_editing ? 'readonly style="background:#ddd"' : ''; ?>>
                </td>
                <td width="15%">Loại sách:</td>
                <td>
                    <select name="cat_id" style="width: 200px;">
                        <?php foreach($cats as $c): ?>
                            <option value="<?php echo $c['cat_id']; ?>" <?php echo ($c['cat_id'] == $cat_id) ? 'selected' : ''; ?>>
                                <?php echo $c['cat_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Tên sách:</td>
                <td><input type="text" name="book_name" value="<?php echo $book_name; ?>" required style="width: 300px;"></td>
                
                <td>Nhà xuất bản:</td>
                <td>
                    <select name="pub_id" style="width: 200px;">
                        <?php foreach($pubs as $p): ?>
                            <option value="<?php echo $p['pub_id']; ?>" <?php echo ($p['pub_id'] == $pub_id) ? 'selected' : ''; ?>>
                                <?php echo $p['pub_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Giá bán:</td>
                <td><input type="number" name="price" value="<?php echo $price; ?>" required> VNĐ</td>
                
                <td>Hình ảnh:</td>
                <td>
                    <input type="file" name="img">
                    <?php if($img != ""): ?>
                        <br><small>Hiện tại: <?php echo $img; ?></small>
                        <img src="../images/book/<?php echo $img; ?>" height="40" style="vertical-align: middle;">
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>Mô tả:</td>
                <td colspan="3">
                    <textarea name="description" rows="3" style="width: 90%;"><?php echo $description; ?></textarea>
                </td>
            </tr>
            <tr>
                <td></td>
                <td colspan="3">
                    <input type="submit" value="<?php echo $is_editing ? 'Cập nhật' : 'Thêm mới'; ?>" style="padding: 5px 20px; font-weight:bold;">
                    <?php if($is_editing): ?>
                        <a href="index.php?mod=book&act=listing" style="margin-left: 10px;">Hủy bỏ</a>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </form>
</div>

<table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; border-color: #ccc; font-size: 14px;">
    <thead>
        <tr style="background-color: #007bff; color: white;">
            <th>Mã</th>
            <th>Hình</th>
            <th>Tên sách</th>
            <th>Giá</th>
            <th>Loại</th>
            <th>NXB</th>
            <th width="100">Chức năng</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($list_books)) {
            foreach ($list_books as $r) {
                // Đường dẫn ảnh
                $imgSrc = "../images/book/" . $r['img'];
                ?>
                <tr>
                    <td><?php echo $r['book_id']; ?></td>
                    <td align="center">
                        <?php if($r['img'] != ""): ?>
                            <img src="<?php echo $imgSrc; ?>" width="50" onerror="this.src='https://via.placeholder.com/50?text=No+Img'">
                        <?php endif; ?>
                    </td>
                    <td>
                        <b><?php echo $r['book_name']; ?></b>
                        <br><i style="color:#666; font-size:12px;"><?php echo substr($r['description'], 0, 50); ?>...</i>
                    </td>
                    <td style="color: red; font-weight: bold;">
                        <?php echo number_format($r['price'], 0, ',', '.'); ?> đ
                    </td>
                    <td><?php echo $r['cat_name']; ?></td>
                    <td><?php echo $r['pub_name']; ?></td>
                    
                    <td align="center">
                        <a href="index.php?mod=book&act=listing&action=edit&id=<?php echo $r['book_id']; ?>" style="text-decoration:none;">
                            📝 Sửa
                        </a>
                        <br><br>
                        <a href="index.php?mod=book&act=listing&action=delete&id=<?php echo $r['book_id']; ?>" 
                           onclick="return confirm('Bạn chắc chắn muốn xóa sách: <?php echo $r['book_name']; ?>?');"
                           style="color: red; text-decoration:none;">
                            🗑️ Xóa
                        </a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='7' align='center' style='padding: 20px;'>Chưa có sách nào!</td></tr>";
        }
        ?>
    </tbody>
</table>