<?php
$db = new Db();

// --- KHỞI TẠO BIẾN ---
$id = "";
$title = "";
$short_content = "";
$content = "";
$img = "";
$hot = 0; // Mặc định không hot
$is_editing = false;
$message = "";

// =================================================================================
// PHẦN 1: XỬ LÝ DATABASE
// =================================================================================

// 1. XỬ LÝ XÓA
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    $sql = "DELETE FROM news WHERE id = ?";
    $result = $db->updateQuery($sql, [$id_to_delete]);
    
    if ($result) {
        echo "<script>alert('Xóa tin tức thành công!'); window.location.href='index.php?mod=news&act=listing';</script>";
    }
}

// 2. XỬ LÝ FORM (THÊM / SỬA)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action_type = $_POST['action_type'];
    $title_input = $_POST['title'];
    $short_input = $_POST['short_content'];
    $content_input = $_POST['content'];
    
    // Xử lý Checkbox Tin Hot (Nếu check thì value=1, không check thì 0)
    $hot_input = isset($_POST['hot']) ? 1 : 0;
    
    // Xử lý Upload ảnh
    $img_name = $_POST['current_img'];
    if (isset($_FILES['img']) && $_FILES['img']['name'] != "") {
        $img_name = $_FILES['img']['name'];
        $target_dir = "../images/news/"; // Lưu vào thư mục images/news/
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        move_uploaded_file($_FILES['img']['tmp_name'], $target_dir . $img_name);
    }

    if ($action_type == 'add') {
        // --- THÊM MỚI (Không cần nhập ID) ---
        $sql = "INSERT INTO news (title, short_content, content, img, hot) VALUES (?, ?, ?, ?, ?)";
        $db->updateQuery($sql, [$title_input, $short_input, $content_input, $img_name, $hot_input]);
        $message = "<p style='color:green; font-weight:bold;'>Đăng tin mới thành công!</p>";
        
    } elseif ($action_type == 'edit') {
        // --- CẬP NHẬT ---
        $id_input = $_POST['id'];
        $sql = "UPDATE news SET title=?, short_content=?, content=?, img=?, hot=? WHERE id=?";
        $db->updateQuery($sql, [$title_input, $short_input, $content_input, $img_name, $hot_input, $id_input]);
        $message = "<p style='color:green; font-weight:bold;'>Cập nhật tin tức thành công!</p>";
        
        // Reset form
        $title = ""; $short_content = ""; $content = ""; $img_name = ""; $hot = 0;
    }
}

// 3. CHUẨN BỊ DỮ LIỆU ĐỂ SỬA
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    $sql = "SELECT * FROM news WHERE id = '$id_to_edit'";
    $rows = $db->selectQuery($sql);
    
    if (count($rows) > 0) {
        $r = $rows[0];
        $id = $r['id'];
        $title = $r['title'];
        $short_content = $r['short_content'];
        $content = $r['content'];
        $img = $r['img'];
        $hot = $r['hot'];
        $is_editing = true;
    }
}

// =================================================================================
// PHẦN 2: HIỂN THỊ GIAO DIỆN
// =================================================================================

$list_news = $db->selectQuery("SELECT * FROM news ORDER BY id DESC");
?>

<h3>Quản lý Tin Tức (News)</h3>
<?php echo $message; ?>

<div style="background: #eef2f5; padding: 15px; border: 1px solid #ccc; margin-bottom: 20px;">
    <h4 style="margin-top:0"><?php echo $is_editing ? "Chỉnh sửa Tin tức" : "Đăng Tin mới"; ?></h4>
    
    <form method="post" action="index.php?mod=news&act=listing" enctype="multipart/form-data">
        <input type="hidden" name="action_type" value="<?php echo $is_editing ? 'edit' : 'add'; ?>">
        <input type="hidden" name="id" value="<?php echo $id; ?>"> <input type="hidden" name="current_img" value="<?php echo $img; ?>">
        
        <table border="0" cellpadding="5" width="100%">
            <tr>
                <td width="15%">Tiêu đề tin:</td>
                <td>
                    <input type="text" name="title" value="<?php echo $title; ?>" required style="width: 100%;">
                </td>
            </tr>
            <tr>
                <td>Hình đại diện:</td>
                <td>
                    <input type="file" name="img">
                    <?php if($img != ""): ?>
                        <br><img src="../images/news/<?php echo $img; ?>" height="50" style="margin-top:5px;">
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>Tóm tắt:</td>
                <td>
                    <textarea name="short_content" rows="2" style="width: 100%;" required><?php echo $short_content; ?></textarea>
                </td>
            </tr>
            <tr>
                <td>Nội dung:</td>
                <td>
                    <textarea name="content" rows="5" style="width: 100%;" required><?php echo $content; ?></textarea>
                </td>
            </tr>
            <tr>
                <td>Tùy chọn:</td>
                <td>
                    <label style="cursor: pointer; font-weight: bold; color: red;">
                        <input type="checkbox" name="hot" value="1" <?php echo ($hot == 1) ? 'checked' : ''; ?>>
                        Tin HOT (Nổi bật)
                    </label>
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="<?php echo $is_editing ? 'Lưu thay đổi' : 'Đăng tin'; ?>" style="padding: 5px 20px; font-weight:bold;">
                    <?php if($is_editing): ?>
                        <a href="index.php?mod=news&act=listing" style="margin-left: 10px;">Hủy bỏ</a>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </form>
</div>

<table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; border-color: #ccc;">
    <thead>
        <tr style="background-color: #007bff; color: white;">
            <th width="50">ID</th>
            <th width="80">Hình</th>
            <th>Tiêu đề / Tóm tắt</th>
            <th width="100">Trạng thái</th>
            <th width="150">Chức năng</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($list_news)) {
            foreach ($list_news as $r) {
                $imgSrc = "../images/news/" . $r['img'];
                ?>
                <tr>
                    <td align="center"><?php echo $r['id']; ?></td>
                    <td align="center">
                        <?php if($r['img'] != ""): ?>
                            <img src="<?php echo $imgSrc; ?>" width="60">
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong style="font-size: 16px; color: #333;"><?php echo $r['title']; ?></strong>
                        <p style="margin: 5px 0 0 0; color: #666; font-size: 13px;">
                            <?php echo $r['short_content']; ?>
                        </p>
                    </td>
                    <td align="center">
                        <?php if($r['hot'] == 1): ?>
                            <span style="background: red; color: white; padding: 3px 8px; font-size: 11px; border-radius: 3px;">HOT</span>
                        <?php else: ?>
                            <span style="background: #eee; color: #333; padding: 3px 8px; font-size: 11px; border-radius: 3px;">Thường</span>
                        <?php endif; ?>
                    </td>
                    <td align="center">
                        <a href="index.php?mod=news&act=listing&action=edit&id=<?php echo $r['id']; ?>" 
                           style="color: blue; font-weight: bold; text-decoration: none;">
                            [Sửa]
                        </a> 
                        | 
                        <a href="index.php?mod=news&act=listing&action=delete&id=<?php echo $r['id']; ?>" 
                           onclick="return confirm('Bạn có chắc chắn muốn xóa tin tức này?');"
                           style="color: red; font-weight: bold; text-decoration: none;">
                            [Xóa]
                        </a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='5' align='center' style='padding: 20px;'>Chưa có tin tức nào!</td></tr>";
        }
        ?>
    </tbody>
</table>