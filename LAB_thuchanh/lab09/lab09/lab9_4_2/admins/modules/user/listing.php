<?php
$db = new Db();

// --- KHỞI TẠO BIẾN ---
$email = "";
$name = "";
$address = "";
$phone = "";
$is_editing = false;
$message = "";

// =================================================================================
// PHẦN 1: XỬ LÝ DATABASE
// =================================================================================

// 1. XỬ LÝ XÓA
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    
    // Xóa user (Lưu ý: Nếu user này đã có đơn hàng, lệnh xóa sẽ xóa luôn đơn hàng 
    // do cơ chế ON DELETE CASCADE trong file SQL của bạn)
    $sql = "DELETE FROM users WHERE email = ?";
    $result = $db->updateQuery($sql, [$id_to_delete]);
    
    if ($result) {
        echo "<script>alert('Xóa người dùng thành công!'); window.location.href='index.php?mod=user&act=listing';</script>";
    }
}

// 2. XỬ LÝ FORM (THÊM / SỬA)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email_input = $_POST['email'];
    $name_input = $_POST['name'];
    $address_input = $_POST['address'];
    $phone_input = $_POST['phone'];
    $password_input = $_POST['password']; // Mật khẩu thô người dùng nhập
    $action_type = $_POST['action_type'];

    if ($action_type == 'add') {
        // --- THÊM MỚI ---
        // 1. Kiểm tra trùng email
        $check = $db->selectQuery("SELECT * FROM users WHERE email = '$email_input'");
        if (count($check) > 0) {
            $message = "<p style='color:red; font-weight:bold;'>Lỗi: Email '$email_input' đã tồn tại!</p>";
        } else {
            // 2. Mã hóa mật khẩu sang MD5 để giống với dữ liệu mẫu
            $pass_hash = md5($password_input); 
            
            $sql = "INSERT INTO users (email, password, name, address, phone) VALUES (?, ?, ?, ?, ?)";
            $db->updateQuery($sql, [$email_input, $pass_hash, $name_input, $address_input, $phone_input]);
            $message = "<p style='color:green; font-weight:bold;'>Thêm người dùng thành công!</p>";
        }
    } elseif ($action_type == 'edit') {
        // --- CẬP NHẬT ---
        // Xử lý mật khẩu: Nếu người dùng nhập ô password thì đổi pass mới, để trống thì giữ pass cũ
        if (!empty($password_input)) {
            $pass_hash = md5($password_input);
            $sql = "UPDATE users SET name=?, address=?, phone=?, password=? WHERE email=?";
            $db->updateQuery($sql, [$name_input, $address_input, $phone_input, $pass_hash, $email_input]);
        } else {
            // Không đổi pass
            $sql = "UPDATE users SET name=?, address=?, phone=? WHERE email=?";
            $db->updateQuery($sql, [$name_input, $address_input, $phone_input, $email_input]);
        }
        
        $message = "<p style='color:green; font-weight:bold;'>Cập nhật thông tin thành công!</p>";
        
        // Reset form
        $email = ""; $name = ""; $address = ""; $phone = "";
    }
}

// 3. CHUẨN BỊ DỮ LIỆU ĐỂ SỬA
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    $sql = "SELECT * FROM users WHERE email = '$id_to_edit'";
    $rows = $db->selectQuery($sql);
    
    if (count($rows) > 0) {
        $r = $rows[0];
        $email = $r['email'];
        $name = $r['name'];
        $address = $r['address'];
        $phone = $r['phone'];
        $is_editing = true;
    }
}

// =================================================================================
// PHẦN 2: HIỂN THỊ GIAO DIỆN
// =================================================================================

$list_users = $db->selectQuery("SELECT * FROM users");
?>

<h3>Quản lý Người sử dụng (Users)</h3>
<?php echo $message; ?>

<div style="background: #eef2f5; padding: 15px; border: 1px solid #ccc; margin-bottom: 20px;">
    <h4 style="margin-top:0"><?php echo $is_editing ? "Chỉnh sửa thông tin User" : "Thêm User mới"; ?></h4>
    
    <form method="post" action="index.php?mod=user&act=listing">
        <input type="hidden" name="action_type" value="<?php echo $is_editing ? 'edit' : 'add'; ?>">
        
        <table border="0" cellpadding="5" width="100%">
            <tr>
                <td width="15%">Email (Tài khoản):</td>
                <td width="35%">
                    <input type="email" name="email" value="<?php echo $email; ?>" required 
                           <?php echo $is_editing ? 'readonly style="background:#ddd"' : ''; ?>>
                </td>
                
                <td width="15%">Mật khẩu:</td>
                <td>
                    <input type="password" name="password" placeholder="<?php echo $is_editing ? 'Để trống nếu không đổi' : 'Nhập mật khẩu...'; ?>" 
                           <?php echo $is_editing ? '' : 'required'; ?>>
                </td>
            </tr>
            <tr>
                <td>Họ tên:</td>
                <td><input type="text" name="name" value="<?php echo $name; ?>" required style="width: 250px;"></td>
                
                <td>Số điện thoại:</td>
                <td><input type="text" name="phone" value="<?php echo $phone; ?>"></td>
            </tr>
            <tr>
                <td>Địa chỉ:</td>
                <td colspan="3">
                    <input type="text" name="address" value="<?php echo $address; ?>" style="width: 90%;">
                </td>
            </tr>
            <tr>
                <td></td>
                <td colspan="3">
                    <input type="submit" value="<?php echo $is_editing ? 'Cập nhật' : 'Thêm mới'; ?>" style="padding: 5px 20px; font-weight:bold;">
                    <?php if($is_editing): ?>
                        <a href="index.php?mod=user&act=listing" style="margin-left: 10px;">Hủy bỏ</a>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </form>
</div>

<table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; border-color: #ccc;">
    <thead>
        <tr style="background-color: #007bff; color: white;">
            <th>Email</th>
            <th>Họ tên</th>
            <th>Địa chỉ</th>
            <th>Điện thoại</th>
            <th width="150">Chức năng</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($list_users)) {
            foreach ($list_users as $r) {
                ?>
                <tr>
                    <td><strong><?php echo $r['email']; ?></strong></td>
                    <td><?php echo $r['name']; ?></td>
                    <td><?php echo $r['address']; ?></td>
                    <td><?php echo $r['phone']; ?></td>
                    <td align="center">
                        <a href="index.php?mod=user&act=listing&action=edit&id=<?php echo $r['email']; ?>" 
                           style="color: blue; font-weight: bold; text-decoration: none;">
                            [Sửa]
                        </a> 
                        | 
                        <a href="index.php?mod=user&act=listing&action=delete&id=<?php echo $r['email']; ?>" 
                           onclick="return confirm('Bạn có chắc chắn muốn xóa user: <?php echo $r['email']; ?>?');"
                           style="color: red; font-weight: bold; text-decoration: none;">
                            [Xóa]
                        </a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='5' align='center' style='padding: 10px;'>Chưa có người dùng nào!</td></tr>";
        }
        ?>
    </tbody>
</table>