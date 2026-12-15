<?php
// Hàm hỗ trợ lấy dữ liệu POST
function postIndex($index, $value="") {
    if (!isset($_POST[$index])) return $value;
    return trim($_POST[$index]);
}

// 1. Hàm kiểm tra Username
function checkUserName($string) {
    if (preg_match("/^[a-zA-Z0-9._-]*$/", $string)) return true;
    return false;
}

// 2. Hàm kiểm tra Email
function checkEmail($string) {
    if (preg_match("/^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}$/", $string)) return true;
    return false;
}

// 3. Hàm kiểm tra Mật khẩu (Nâng cao)
// Tối thiểu 8 ký tự, ít nhất 1 thường, 1 hoa, 1 số
function checkPassword($string) {
    $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/";
    if (preg_match($pattern, $string)) return true;
    return false;
}

// 4. Hàm kiểm tra Số điện thoại
// Chỉ nhận số, tối thiểu 10 số
function checkPhone($string) {
    if (preg_match("/^[0-9]{10,}$/", $string)) return true;
    return false;
}

// 5. Hàm kiểm tra Ngày sinh (Đã đổi tên để tránh lỗi trùng hàm hệ thống)
function checkBirthDate($string) {
    // Định dạng dd/mm/yyyy hoặc dd-mm-yyyy
    if (preg_match("/^\d{1,2}[-\/]\d{1,2}[-\/]\d{4}$/", $string)) return true;
    return false;
}

// Lấy dữ liệu từ form
$sm = postIndex("submit");
$username = postIndex("username");
$password = postIndex("password");
$email = postIndex("email");
$phone = postIndex("phone");
$dob = postIndex("dob"); 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <title>Lab 6.3 - Regex Validation</title>
    <style>
        body { font-family: sans-serif; }
        fieldset{width:60%; margin:50px auto; border: 1px solid #ccc; padding: 20px;}
        legend { font-weight: bold; font-size: 1.2em; padding: 0 10px;}
        .info{width:600px; margin:10px auto; padding: 15px; border-radius: 5px;}
        .error { color:#d32f2f; background:#ffcdd2; border: 1px solid #e57373; }
        .success { color: #2e7d32; background: #c8e6c9; border: 1px solid #81c784; }
        table { border-collapse: collapse; width: 100%; }
        table tr td { padding: 8px; }
        input[type="text"], input[type="password"] { width: 250px; padding: 5px; }
        input[type="submit"] { padding: 8px 20px; cursor: pointer; }
        .hint { font-size: 0.9em; color: #666; font-style: italic; }
    </style>
</head>
<body>

<fieldset>
    <legend>Đăng ký thông tin (Regex Check)</legend>
    <form action="" method="post">
        <table align="center">
            <tr>
                <td width="150">Username:</td>
                <td><input type="text" name="username" value="<?php echo $username;?>"></td>
            </tr>
            <tr>
                <td>Mật khẩu:</td>
                <td>
                    <input type="text" name="password" value="<?php echo $password;?>"> 
                    <span class="hint"><br>(Min 8 ký tự, 1 hoa, 1 thường, 1 số)</span>
                </td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="text" name="email" value="<?php echo $email;?>"></td>
            </tr>
            <tr>
                <td>Điện thoại:</td>
                <td>
                    <input type="text" name="phone" value="<?php echo $phone;?>">
                    <span class="hint">(Chỉ nhập số)</span>
                </td>
            </tr>
            <tr>
                <td>Ngày sinh:</td>
                <td>
                    <input type="text" name="dob" value="<?php echo $dob;?>">
                    <span class="hint">(dd/mm/yyyy)</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center"><br><input type="submit" value="Đăng ký tài khoản" name="submit"></td>
            </tr>
        </table>
    </form>
</fieldset>

<?php
// Xử lý khi người dùng nhấn Submit
if ($sm != "") {
    $errors = []; // Mảng chứa danh sách lỗi

    if (!checkUserName($username)) 
        $errors[] = "Username: Chỉ chứa ký tự a-z, A-Z, số 0-9, dấu ., _, -";
    
    if (!checkPassword($password)) 
        $errors[] = "Mật khẩu: Chưa đủ mạnh (Cần ít nhất 8 ký tự, bao gồm chữ hoa, chữ thường và số).";
    
    if (!checkEmail($email)) 
        $errors[] = "Email: Sai định dạng.";
    
    if (!checkPhone($phone)) 
        $errors[] = "Điện thoại: Phải là chuỗi số (tối thiểu 10 số).";
    
    // GỌI HÀM ĐÃ ĐỔI TÊN Ở ĐÂY
    if (!checkBirthDate($dob)) 
        $errors[] = "Ngày sinh: Sai định dạng (Yêu cầu dd/mm/yyyy hoặc dd-mm-yyyy).";

    // Hiển thị kết quả
    if (count($errors) > 0) {
        echo '<div class="info error"><b>Có lỗi xảy ra:</b><br><ul>';
        foreach ($errors as $err) {
            echo "<li>" . $err . "</li>";
        }
        echo '</ul></div>';
    } else {
        echo '<div class="info success">';
        echo "<b>Đăng ký thành công!</b><br>";
        echo "Xin chào: " . htmlspecialchars($username) . "<br>";
        echo "Email: " . htmlspecialchars($email);
        echo '</div>';
    }
}
?>
</body>
</html>