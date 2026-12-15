<?php
function postIndex($index, $value="") {
    if (!isset($_POST[$index])) return $value;
    return trim($_POST[$index]);
}

$username = postIndex("username");
$password1_raw = postIndex("password"); // Lấy pass thô
$password2_raw = postIndex("password_confirm"); // Lấy pass nhập lại
$name = postIndex("name");
$thong_tin = postIndex("thong_tin"); // Lấy dữ liệu từ textarea
$sm = postIndex("submit");

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <title>Lab 6 - Vận Dụng</title>
    <style>
        fieldset{width:50%; margin:100px auto;}
        .info{width:600px; color:#006; background:#6FC; margin:0 auto; padding: 10px;}
        textarea { width: 98%; }
    </style>
</head>
<body>
<fieldset>
    <legend>Thông tin đăng ký (Nâng cao)</legend>
    <form action="" method="post">
        <table align="center">
            <tr><td>Tên đăng nhập:</td><td><input type="text" name="username" value="<?php echo $username;?>"></td></tr>
            <tr><td>Mật khẩu:</td><td><input type="password" name="password"></td></tr>
            <tr><td>Nhập lại MK:</td><td><input type="password" name="password_confirm"></td></tr>
            <tr><td>Họ Tên:</td><td><input type="text" name="name" value="<?php echo $name;?>"></td></tr>
            
            <tr><td colspan="2">Thông tin thêm:</td></tr>
            <tr><td colspan="2"><textarea name="thong_tin" rows="5"><?php echo $thong_tin;?></textarea></td></tr>
            
            <tr><td colspan="2" align="center"><input type="submit" value="submit" name="submit"></td></tr>
        </table>
    </form>
</fieldset>

<?php
if ($sm != "") {
    $err = "";
    if (strlen($username) < 6) $err .= "Username ít nhất phải 6 ký tự!<br>";
    if ($password1_raw != $password2_raw) $err .= "Mật khẩu nhập lại không khớp.<br>";
    if (strlen($password1_raw) < 8) $err .= "Mật khẩu phải ít nhất 8 ký tự.<br>";
    if (str_word_count($name) < 2) $err .= "Họ tên phải chứa ít nhất 2 từ.<br>";

    echo '<div class="info">';
    if ($err != "") {
        echo $err;
    } else {
        // 1. Mã hóa kết hợp MD5 và SHA1
        $pass_encrypted = sha1(md5($password1_raw));

        // 2. Xử lý field 'thong_tin'
        
        // a. Loại bỏ thẻ HTML (strip_tags)
        $thong_tin_no_html = strip_tags($thong_tin);

        // b. Thêm dấu \ trước dấu ' (addslashes)
        $thong_tin_add_slashes = addslashes($thong_tin_no_html);

        // c. Loại bỏ dấu \ trước ký tự đặc biệt (stripslashes)
        // Đề bài yêu cầu thêm rồi lại loại bỏ để xuất ra màn hình
        $thong_tin_stripped = stripslashes($thong_tin_add_slashes);

        // d. Thay thế xuống dòng \n thành thẻ <br> (nl2br)
        $thong_tin_display = nl2br($thong_tin_stripped);

        // Hiển thị kết quả
        echo "<b>Đăng ký thành công!</b><br>";
        echo "Username: $username <br>";
        echo "Mật khẩu (SHA1 + MD5): $pass_encrypted <br>";
        echo "Họ tên: " . ucwords($name) . "<br>";
        
        echo "<hr><b>Xử lý Thông tin thêm:</b><br>";
        echo "1. Chuỗi gốc đã loại bỏ HTML: " . htmlspecialchars($thong_tin_no_html) . "<br>";
        echo "2. Chuỗi sau khi thêm slash (\): " . htmlspecialchars($thong_tin_add_slashes) . "<br>";
        echo "3. Chuỗi hiển thị cuối cùng (bỏ slash + nl2br): <br>" . $thong_tin_display;
    }
    echo '</div>';
}
?>
</body>
</html>