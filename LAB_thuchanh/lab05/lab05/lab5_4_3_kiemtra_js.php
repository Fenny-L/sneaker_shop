<?php
// ---- LỚP PHÒNG THỦ 3: SERVER-SIDE (PHP) ----
// (Gần như giống hệt lab5_4_3.php)

$errors = [];
$success_message = "";

// Gán giá trị mặc định cho "sticky form"
$ten_dn = $gioi_tinh = $tinh = "";
$so_thich = [];

// Chỉ xử lý khi form được gửi đi
if (isset($_POST['submit_register'])) {

    // --- 1. Lấy dữ liệu từ form ---
    $ten_dn    = isset($_POST['ten_dn']) ? $_POST['ten_dn'] : "";
    $mat_khau  = isset($_POST['mat_khau']) ? $_POST['mat_khau'] : "";
    $nhap_lai_mk = isset($_POST['nhap_lai_mk']) ? $_POST['nhap_lai_mk'] : "";
    $gioi_tinh = isset($_POST['gioi_tinh']) ? $_POST['gioi_tinh'] : "";
    $so_thich  = isset($_POST['so_thich']) ? (array)$_POST['so_thich'] : [];
    $tinh      = isset($_POST['tinh']) ? $_POST['tinh'] : "";
    
    // --- 2. Kiểm tra dữ liệu (Validation) ---
    // (JavaScript/HTML5 đã kiểm tra, nhưng ta vẫn phải kiểm tra lại)
    if (empty($ten_dn)) $errors[] = "[PHP] Vui lòng nhập Tên đăng nhập.";
    if (empty($mat_khau)) $errors[] = "[PHP] Vui lòng nhập Mật khẩu.";
    if (empty($nhap_lai_mk)) $errors[] = "[PHP] Vui lòng Nhập lại mật khẩu.";
    if ($mat_khau != $nhap_lai_mk) $errors[] = "[PHP] Mật khẩu không trùng khớp.";
    if (empty($gioi_tinh)) $errors[] = "[PHP] Vui lòng chọn Giới tính.";
    if (empty($tinh)) $errors[] = "[PHP] Vui lòng chọn Tỉnh/Thành phố."; // Cập nhật so với 4.3

    // Kiểm tra hình ảnh
    if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == UPLOAD_ERR_OK) {
        $hinh_anh = $_FILES['hinh_anh'];
        $file_type = $hinh_anh['type'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/bmp', 'image/gif'];

        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "[PHP] File hình ảnh phải là .jpg, .png, .bmp, hoặc .gif.";
        }
    }

    // --- 3. Xử lý kết quả ---
    if (empty($errors)) {
        // (Code xử lý đăng ký thành công...)
        $success_message = "<h4>🎉 Đăng ký thành công! (Dữ liệu đã qua Server)</h4>";
        $success_message .= "Tên đăng nhập: " . htmlspecialchars($ten_dn) . "<br>";
        $success_message .= "Giới tính: " . ($gioi_tinh == 'nam' ? 'Nam' : 'Nữ') . "<br>";
        $success_message .= "Tỉnh: " . htmlspecialchars($tinh) . "<br>";
        
        // Reset form
        $ten_dn = $gioi_tinh = $tinh = ""; $so_thich = [];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Đăng ký (Kiểm tra JS + HTML5)</title>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { border: 1px solid #ccc; padding: 20px; border-radius: 8px; max-width: 500px; background: #f9f9f9; }
        label { font-weight: bold; display: block; margin-top: 10px; }
        input[type="text"], input[type="password"], select { width: 95%; padding: 8px; margin-top: 5px; }
        
        /* Box hiển thị lỗi */
        .error-box { color: #D8000C; background: #FFD2D2; border: 1px solid #D8000C; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .success-box { color: #4F8A10; background: #DFF2BF; border: 1px solid #4F8A10; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        
        /* Box cho lỗi JavaScript */
        #js-errors { display: none; /* Ẩn ban đầu */ }
    </style>
</head>
<body>

    <h2>Đăng ký thành viên (JS + HTML5)</h2>

    <div class="error-box" id="js-errors"></div>
    
    <?php
    if (!empty($errors)) {
        echo "<div class='error-box'>";
        foreach ($errors as $err) {
            echo "- " . $err . "<br>";
        }
        echo "</div>";
    }
    if (!empty($success_message)) {
        echo "<div class='success-box'>" . $success_message . "</div>";
    }
    ?>

    <form action="" method="post" enctype="multipart/form-data" onsubmit="return validateForm();">

        <label>Tên đăng nhập (*)</label>
        <input type="text" name="ten_dn" id="ten_dn" value="<?php echo htmlspecialchars($ten_dn); ?>" required>

        <label>Mật khẩu (*)</label>
        <input type="password" name="mat_khau" id="mat_khau" value="" required>

        <label>Nhập lại mật khẩu (*)</label>
        <input type="password" name="nhap_lai_mk" id="nhap_lai_mk" value="" required>

        <label>Giới tính (*)</label>
        <input type="radio" name="gioi_tinh" value="nam" <?php if ($gioi_tinh == 'nam') echo 'checked'; ?> required> Nam
        <input type="radio" name="gioi_tinh" value="nu" <?php if ($gioi_tinh == 'nu') echo 'checked'; ?>> Nữ

        <label>Sở Thích</label>
        <input type="checkbox" name="so_thich[]" value="The thao" <?php if (in_array('The thao', $so_thich)) echo 'checked'; ?>> Thể thao
        <input type="checkbox" name="so_thich[]" value="Doc sach" <?php if (in_array('Doc sach', $so_thich)) echo 'checked'; ?>> Đọc sách

        <label>Hình ảnh (Tùy chọn)</label>
        <input type="file" name="hinh_anh" id="hinh_anh" accept="image/jpeg,image/png,image/bmp,image/gif">

        <label>Tỉnh (*)</label>
        <select name="tinh" id="tinh" required>
            <option value="">-- Chọn Tỉnh/Thành phố --</option>
            <option value="Hà Nội" <?php if ($tinh == 'Hà Nội') echo 'selected'; ?>>Hà Nội</option>
            <option value="Đà Nẵng" <?php if ($tinh == 'Đà Nẵng') echo 'selected'; ?>>Đà Nẵng</option>
            <option value="TP. HCM" <?php if ($tinh == 'TP. HCM') echo 'selected'; ?>>TP. Hồ Chí Minh</option>
        </select>
        
        <br><br>
        <input type="submit" name="submit_register" value="Đăng ký">
        <input type="reset" value="Làm lại">

    </form>

<script>
    // Hàm này sẽ được gọi khi form được 'submit'
    function validateForm() {
        // Mảng để "thu thập" các lỗi từ JavaScript
        var jsErrors = [];
        
        // 1. Lấy giá trị từ các trường
        var matKhau = document.getElementById('mat_khau').value;
        var nhapLaiMK = document.getElementById('nhap_lai_mk').value;
        var hinhAnh = document.getElementById('hinh_anh');
        
        // 2. Kiểm tra logic: Mật khẩu trùng khớp
        // (Chỉ kiểm tra nếu cả 2 đều đã được nhập - việc 'required' do HTML5 lo)
        if (matKhau !== "" && nhapLaiMK !== "" && matKhau !== nhapLaiMK) {
            jsErrors.push("[JS] Mật khẩu và Nhập lại mật khẩu không trùng khớp.");
        }

        // 3. Kiểm tra logic: Loại file hình ảnh (nếu có chọn file)
        if (hinhAnh.files.length > 0) {
            var fileName = hinhAnh.files[0].name;
            // Kiểm tra đuôi file
            var fileExtension = fileName.split('.').pop().toLowerCase();
            var allowedExtensions = ['jpg', 'jpeg', 'png', 'bmp', 'gif'];
            
            if (allowedExtensions.indexOf(fileExtension) === -1) { // -1 là không tìm thấy
                jsErrors.push("[JS] File hình ảnh phải là .jpg, .png, .bmp, hoặc .gif.");
            }
        }
        
        // 4. Xử lý kết quả kiểm tra
        var errorBox = document.getElementById('js-errors');
        if (jsErrors.length > 0) {
            // Nếu có lỗi
            errorBox.innerHTML = jsErrors.join('<br>'); // Nối các lỗi lại
            errorBox.style.display = 'block'; // Hiện box lỗi
            return false; // QUAN TRỌNG: Ngăn form gửi đi (không submit)
        } else {
            // Nếu không có lỗi
            errorBox.style.display = 'none'; // Ẩn box lỗi
            return true; // QUAN TRỌNG: Cho phép form gửi đi (submit)
        }
    }
</script>

</body>
</html>