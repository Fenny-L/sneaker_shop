<?php
// ---- PHẦN B: NHẬN VÀ XỬ LÝ DỮ LIỆU ----

// Khởi tạo mảng để chứa lỗi và các biến cho "sticky form"
$errors = []; // Mảng chứa các thông báo lỗi
$success_message = ""; // Chuỗi thông báo thành công

// Gán giá trị mặc định cho "sticky form"
$ten_dn = "";
$gioi_tinh = "";
$so_thich = []; // Sở thích là một mảng
$tinh = "";

// Chỉ xử lý khi người dùng nhấn nút "submit_register"
if (isset($_POST['submit_register'])) {

    // --- 1. Lấy dữ liệu từ form (kể cả khi lỗi) để làm "sticky form" ---
    $ten_dn    = isset($_POST['ten_dn']) ? $_POST['ten_dn'] : "";
    $mat_khau  = isset($_POST['mat_khau']) ? $_POST['mat_khau'] : "";
    $nhap_lai_mk = isset($_POST['nhap_lai_mk']) ? $_POST['nhap_lai_mk'] : "";
    $gioi_tinh = isset($_POST['gioi_tinh']) ? $_POST['gioi_tinh'] : "";
    $so_thich  = isset($_POST['so_thich']) ? (array)$_POST['so_thich'] : [];
    $tinh      = isset($_POST['tinh']) ? $_POST['tinh'] : "";
    
    // --- 2. Kiểm tra dữ liệu (Validation) ---

    // (*) Tên đăng nhập
    if (empty($ten_dn)) {
        $errors[] = "Vui lòng nhập Tên đăng nhập.";
    }

    // (*) Mật khẩu
    if (empty($mat_khau)) {
        $errors[] = "Vui lòng nhập Mật khẩu.";
    }

    // (*) Nhập lại mật khẩu
    if (empty($nhap_lai_mk)) {
        $errors[] = "Vui lòng Nhập lại mật khẩu.";
    }

    // (*) Kiểm tra mật khẩu trùng khớp
    // (Chỉ kiểm tra nếu cả 2 đều không rỗng)
    if (!empty($mat_khau) && !empty($nhap_lai_mk) && $mat_khau != $nhap_lai_mk) {
        $errors[] = "Mật khẩu và Nhập lại mật khẩu không trùng khớp.";
    }

    // (*) Giới tính
    if (empty($gioi_tinh)) {
        $errors[] = "Vui lòng chọn Giới tính.";
    }

    // (*) Tỉnh
    if (empty($tinh) || $tinh == "chon_tinh") {
        $errors[] = "Vui lòng chọn Tỉnh/Thành phố.";
    }

    // (Tùy chọn) Hình ảnh
    // Chỉ kiểm tra nếu có file được tải lên (size > 0 hoặc error = 0)
    if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == UPLOAD_ERR_OK) {
        
        $hinh_anh = $_FILES['hinh_anh'];
        
        // Lấy kiểu file (MIME type)
        $file_type = $hinh_anh['type'];
        
        // Danh sách các kiểu file hình ảnh cho phép
        $allowed_types = ['image/jpeg', 'image/png', 'image/bmp', 'image/gif'];

        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "File hình ảnh phải là .jpg, .png, .bmp, hoặc .gif.";
        }
        
    } elseif (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] != UPLOAD_ERR_NO_FILE) {
        // Có lỗi gì đó trong quá trình upload (ví dụ file quá lớn)
        $errors[] = "Có lỗi xảy ra với file hình ảnh.";
    }

    // --- 3. Xử lý kết quả ---
    if (empty($errors)) {
        // HỢP LỆ: In ra thông tin
        $success_message = "<h4>🎉 Đăng ký thành công!</h4>";
        $success_message .= "Tên đăng nhập: " . htmlspecialchars($ten_dn) . "<br>";
        // (Lưu ý: Không bao giờ in mật khẩu ra màn hình)
        $success_message .= "Giới tính: " . ($gioi_tinh == 'nam' ? 'Nam' : 'Nữ') . "<br>";
        
        if (!empty($so_thich)) {
            // Chuyển mảng sở thích thành chuỗi, cách nhau bởi dấu phẩy
            $so_thich_str = implode(', ', $so_thich);
            $success_message .= "Sở thích: " . htmlspecialchars($so_thich_str) . "<br>";
        } else {
            $success_message .= "Sở thích: Không có<br>";
        }

        $success_message .= "Tỉnh: " . htmlspecialchars($tinh) . "<br>";

        if (isset($hinh_anh)) {
            $success_message .= "Hình ảnh: " . htmlspecialchars($hinh_anh['name']) . "<br>";
        } else {
            $success_message .= "Hình ảnh: Không tải lên<br>";
        }
        
        // Reset form (xóa các biến sticky) sau khi thành công
        $ten_dn = $gioi_tinh = $tinh = "";
        $so_thich = [];

    } 
    // Nếu KHÔNG rỗng (có lỗi), thì mảng $errors sẽ được in ra ở phần HTML bên dưới.
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Đăng ký thành viên</title>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { border: 1px solid #ccc; padding: 20px; border-radius: 8px; max-width: 500px; background: #f9f9f9; }
        label { font-weight: bold; display: block; margin-top: 10px; }
        input[type="text"], input[type="password"], select { width: 95%; padding: 8px; margin-top: 5px; }
        .error-box { color: #D8000C; background: #FFD2D2; border: 1px solid #D8000C; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .success-box { color: #4F8A10; background: #DFF2BF; border: 1px solid #4F8A10; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <h2>Đăng ký thành viên</h2>
    <p>Các trường có dấu (*) là bắt buộc.</p>

    <?php
    // In ra các lỗi nếu có
    if (!empty($errors)) {
        echo "<div class='error-box'>";
        foreach ($errors as $err) {
            echo "- " . $err . "<br>";
        }
        echo "</div>";
    }

    // In ra thông báo thành công nếu có
    if (!empty($success_message)) {
        echo "<div class='success-box'>" . $success_message . "</div>";
    }
    ?>

    <form action="lab5_4_3.php" method="post" enctype="multipart/form-data">

        <label>Tên đăng nhập (*)</label>
        <input type="text" name="ten_dn" value="<?php echo htmlspecialchars($ten_dn); ?>">

        <label>Mật khẩu (*)</label>
        <input type="password" name="mat_khau" value="">

        <label>Nhập lại mật khẩu (*)</label>
        <input type="password" name="nhap_lai_mk" value="">

        <label>Giới tính (*)</label>
        <input type="radio" name="gioi_tinh" value="nam" <?php if ($gioi_tinh == 'nam') echo 'checked'; ?>> Nam
        <input type="radio" name="gioi_tinh" value="nu" <?php if ($gioi_tinh == 'nu') echo 'checked'; ?>> Nữ

        <label>Sở Thích</label>
        <input type="checkbox" name="so_thich[]" value="The thao" <?php if (in_array('The thao', $so_thich)) echo 'checked'; ?>> Thể thao
        <input type="checkbox" name="so_thich[]" value="Doc sach" <?php if (in_array('Doc sach', $so_thich)) echo 'checked'; ?>> Đọc sách
        <input type="checkbox" name="so_thich[]" value="Du lich" <?php if (in_array('Du lich', $so_thich)) echo 'checked'; ?>> Du lịch

        <label>Hình ảnh (Tùy chọn)</label>
        <input type="file" name="hinh_anh">

        <label>Tỉnh (*)</label>
        <select name="tinh">
            <option value="chon_tinh">-- Chọn Tỉnh/Thành phố --</option>
            <option value="Hà Nội" <?php if ($tinh == 'Hà Nội') echo 'selected'; ?>>Hà Nội</option>
            <option value="Đà Nẵng" <?php if ($tinh == 'Đà Nẵng') echo 'selected'; ?>>Đà Nẵng</option>
            <option value="TP. HCM" <?php if ($tinh == 'TP. HCM') echo 'selected'; ?>>TP. Hồ Chí Minh</option>
            <option value="Cần Thơ" <?php if ($tinh == 'Cần Thơ') echo 'selected'; ?>>Cần Thơ</option>
        </select>
        
        <br><br>
        <input type="submit" name="submit_register" value="Đăng ký">
        <input type="reset" value="Làm lại">

    </form>

</body>
</html>