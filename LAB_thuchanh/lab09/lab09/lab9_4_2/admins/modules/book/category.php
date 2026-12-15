<?php
$db = new Db();

// --- KHỞI TẠO BIẾN ---
$cat_id = "";
$cat_name = "";
$is_editing = false;
$message = "";

// =================================================================================
// PHẦN 1: XỬ LÝ DATABASE (THÊM - SỬA - XÓA)
// =================================================================================

// 1. XỬ LÝ XÓA
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    // Xóa trong database
    $sql = "DELETE FROM category WHERE cat_id = ?";
    $result = $db->updateQuery($sql, [$id_to_delete]);
    
    if ($result) {
        echo "<script>alert('Đã xóa loại sách thành công!'); window.location.href='index.php?mod=book&act=category';</script>";
    }
}

// 2. XỬ LÝ FORM (THÊM / SỬA)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cat_id_input = $_POST['cat_id'];
    $cat_name_input = $_POST['cat_name'];
    $action_type = $_POST['action_type'];

    if ($action_type == 'add') {
        // --- THÊM MỚI ---
        // Kiểm tra trùng mã
        $check = $db->selectQuery("SELECT * FROM category WHERE cat_id = '$cat_id_input'");
        if (count($check) > 0) {
            $message = "<p style='color:red; font-weight:bold;'>Lỗi: Mã loại '$cat_id_input' đã tồn tại!</p>";
        } else {
            $sql = "INSERT INTO category (cat_id, cat_name) VALUES (?, ?)";
            $db->updateQuery($sql, [$cat_id_input, $cat_name_input]);
            $message = "<p style='color:green; font-weight:bold;'>Thêm mới thành công!</p>";
        }
    } elseif ($action_type == 'edit') {
        // --- CẬP NHẬT ---
        $sql = "UPDATE category SET cat_name = ? WHERE cat_id = ?";
        $db->updateQuery($sql, [$cat_name_input, $cat_id_input]);
        $message = "<p style='color:green; font-weight:bold;'>Cập nhật thành công!</p>";
        
        // Reset form sau khi sửa
        $cat_id_input = "";
        $cat_name_input = "";
    }
}

// 3. CHUẨN BỊ DỮ LIỆU ĐỂ SỬA (khi bấm nút Sửa)
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    $sql = "SELECT * FROM category WHERE cat_id = '$id_to_edit'";
    $rows = $db->selectQuery($sql);
    
    if (count($rows) > 0) {
        $cat_id = $rows[0]['cat_id'];
        $cat_name = $rows[0]['cat_name'];
        $is_editing = true;
    }
}

// =================================================================================
// PHẦN 2: HIỂN THỊ GIAO DIỆN
// =================================================================================

$list_category = $db->selectQuery("SELECT * FROM category");
?>

<h3>Quản lý Loại Sách (Category)</h3>
<?php echo $message; ?>

<div style="background: #eef2f5; padding: 15px; border: 1px solid #ccc; margin-bottom: 20px; width: 60%;">
    <h4 style="margin-top:0"><?php echo $is_editing ? "Chỉnh sửa Loại sách" : "Thêm Loại sách mới"; ?></h4>
    
    <form method="post" action="index.php?mod=book&act=category">
        <input type="hidden" name="action_type" value="<?php echo $is_editing ? 'edit' : 'add'; ?>">
        
        <table border="0" cellpadding="5">
            <tr>
                <td>Mã Loại:</td>
                <td>
                    <input type="text" name="cat_id" value="<?php echo $cat_id; ?>" required 
                           <?php echo $is_editing ? 'readonly style="background:#ddd"' : ''; ?>>
                    <small><i>(Ví dụ: th, kt, vh...)</i></small>
                </td>
            </tr>
            <tr>
                <td>Tên Loại sách:</td>
                <td>
                    <input type="text" name="cat_name" value="<?php echo $cat_name; ?>" required style="width: 250px;">
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="<?php echo $is_editing ? 'Cập nhật' : 'Thêm mới'; ?>" style="padding: 5px 15px;">
                    <?php if($is_editing): ?>
                        <a href="index.php?mod=book&act=category" style="margin-left: 10px;">Hủy bỏ</a>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </form>
</div>

<table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; border-color: #ccc;">
    <thead>
        <tr style="background-color: #007bff; color: white;">
            <th style="padding: 10px; text-align: left;">Mã Loại (cat_id)</th>
            <th style="padding: 10px; text-align: left;">Tên Loại sách (cat_name)</th>
            <th style="padding: 10px; text-align: center; width: 150px;">Chức năng</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($list_category)) {
            foreach ($list_category as $r) {
                ?>
                <tr>
                    <td style="padding: 8px;"><?php echo $r['cat_id']; ?></td> 
                    <td style="padding: 8px;"><?php echo $r['cat_name']; ?></td>
                    <td align="center" style="padding: 8px;">
                        <a href="index.php?mod=book&act=category&action=edit&id=<?php echo $r['cat_id']; ?>" 
                           style="color: blue; font-weight: bold; text-decoration: none;">
                            [Sửa]
                        </a> 
                        | 
                        <a href="index.php?mod=book&act=category&action=delete&id=<?php echo $r['cat_id']; ?>" 
                           onclick="return confirm('Bạn có chắc chắn muốn xóa loại: <?php echo $r['cat_name']; ?>?');"
                           style="color: red; font-weight: bold; text-decoration: none;">
                            [Xóa]
                        </a>
                    </td>
                </tr>
                <?php
            }
        } else {
            // Đã sửa lỗi dấu nháy ở dòng này
            echo "<tr><td colspan='3' align='center' style='padding: 10px;'>Chưa có dữ liệu!</td></tr>";
        }
        ?>
    </tbody>
</table>