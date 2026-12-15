<?php
$db = new Db();

// --- BIẾN KHỞI TẠO ---
$pub_id = "";
$pub_name = "";
$is_editing = false;
$message = "";

// =================================================================================
// PHẦN 1: XỬ LÝ DATABASE
// =================================================================================

// 1. XỬ LÝ XÓA
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    $sql = "DELETE FROM publisher WHERE pub_id = ?";
    $result = $db->updateQuery($sql, [$id_to_delete]);
    
    if ($result) {
        echo "<script>alert('Xóa nhà xuất bản thành công!'); window.location.href='index.php?mod=book&act=publisher';</script>";
    }
}

// 2. XỬ LÝ FORM (THÊM / SỬA)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pub_id_input = $_POST['pub_id'];
    $pub_name_input = $_POST['pub_name'];
    $action_type = $_POST['action_type'];

    if ($action_type == 'add') {
        // --- THÊM MỚI ---
        // Kiểm tra trùng mã
        $check = $db->selectQuery("SELECT * FROM publisher WHERE pub_id = '$pub_id_input'");
        if (count($check) > 0) {
            $message = "<p style='color:red; font-weight:bold;'>Lỗi: Mã NXB '$pub_id_input' đã tồn tại!</p>";
        } else {
            $sql = "INSERT INTO publisher (pub_id, pub_name) VALUES (?, ?)";
            $db->updateQuery($sql, [$pub_id_input, $pub_name_input]);
            $message = "<p style='color:green; font-weight:bold;'>Thêm mới thành công!</p>";
        }
    } elseif ($action_type == 'edit') {
        // --- CẬP NHẬT ---
        $sql = "UPDATE publisher SET pub_name = ? WHERE pub_id = ?";
        $db->updateQuery($sql, [$pub_name_input, $pub_id_input]);
        $message = "<p style='color:green; font-weight:bold;'>Cập nhật thành công!</p>";
        
        // Reset form
        $pub_id_input = "";
        $pub_name_input = "";
    }
}

// 3. CHUẨN BỊ DỮ LIỆU ĐỂ SỬA
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    $sql = "SELECT * FROM publisher WHERE pub_id = '$id_to_edit'";
    $rows = $db->selectQuery($sql);
    
    if (count($rows) > 0) {
        $pub_id = $rows[0]['pub_id'];
        $pub_name = $rows[0]['pub_name'];
        $is_editing = true;
    }
}

// =================================================================================
// PHẦN 2: HIỂN THỊ GIAO DIỆN
// =================================================================================

$list_publisher = $db->selectQuery("SELECT * FROM publisher");
?>

<h3>Quản lý Nhà Xuất Bản (Publisher)</h3>
<?php echo $message; ?>

<div style="background: #eef2f5; padding: 15px; border: 1px solid #ccc; margin-bottom: 20px; width: 60%;">
    <h4 style="margin-top:0"><?php echo $is_editing ? "Chỉnh sửa Nhà xuất bản" : "Thêm Nhà xuất bản mới"; ?></h4>
    
    <form method="post" action="index.php?mod=book&act=publisher">
        <input type="hidden" name="action_type" value="<?php echo $is_editing ? 'edit' : 'add'; ?>">
        
        <table border="0" cellpadding="5">
            <tr>
                <td>Mã NXB:</td>
                <td>
                    <input type="text" name="pub_id" value="<?php echo $pub_id; ?>" required 
                           <?php echo $is_editing ? 'readonly style="background:#ddd"' : ''; ?>>
                    <small><i>(Ví dụ: gd, kimdong...)</i></small>
                </td>
            </tr>
            <tr>
                <td>Tên NXB:</td>
                <td>
                    <input type="text" name="pub_name" value="<?php echo $pub_name; ?>" required style="width: 250px;">
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="<?php echo $is_editing ? 'Cập nhật' : 'Thêm mới'; ?>" style="padding: 5px 15px;">
                    <?php if($is_editing): ?>
                        <a href="index.php?mod=book&act=publisher" style="margin-left: 10px;">Hủy bỏ</a>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </form>
</div>

<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <thead>
        <tr style="background-color: #007bff; color: white;">
            <th>Mã NXB (pub_id)</th>
            <th>Tên Nhà xuất bản (pub_name)</th>
            <th width="150">Chức năng</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($list_publisher)) {
            foreach ($list_publisher as $r) {
                ?>
                <tr>
                    <td><?php echo $r['pub_id']; ?></td> 
                    <td><?php echo $r['pub_name']; ?></td>
                    <td align="center">
                        <a href="index.php?mod=book&act=publisher&action=edit&id=<?php echo $r['pub_id']; ?>">
                            [Sửa]
                        </a> 
                        | 
                        <a href="index.php?mod=book&act=publisher&action=delete&id=<?php echo $r['pub_id']; ?>" 
                           onclick="return confirm('Bạn có chắc chắn muốn xóa NXB: <?php echo $r['pub_name']; ?>?');"
                           style="color: red;">
                            [Xóa]
                        </a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='3' align='center'>Chưa có dữ liệu!</td></tr>";
        }
        ?>
    </tbody>
</table>