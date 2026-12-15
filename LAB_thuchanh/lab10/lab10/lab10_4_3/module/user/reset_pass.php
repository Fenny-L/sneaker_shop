<?php
if (!defined("ROOT")) {
    echo "Err!";
    exit;
}
?>
<fieldset>
    <legend>Đặt lại mật khẩu</legend>
    <form action="index.php?mod=user&ac=do_reset" method="post">
        <table align="center">
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" required placeholder="email@example.com"></td>
            </tr>
            <tr>
                <td>Mật khẩu reset (từ email):</td>
                <td><input type="text" name="reset_token" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Xác nhận"></td>
            </tr>
        </table>
    </form>
</fieldset>

<?php
$ac = Utils::getIndex("ac");
if ($ac == "do_reset") {
    $email = $_POST["email"];
    $token = $_POST["reset_token"];

    $sql = "SELECT * FROM users WHERE email = :email AND pass_reset = :token";
    $arr = array(":email" => $email, ":token" => $token);
    $user = $db->exeQuery($sql, $arr);

    if (count($user) > 0) {
        // Reset successful: update main password to the random token (or could ask for new one)
        // Requirement says: "take random password and update to main password"
        $new_pass_md5 = md5($token);

        $sql_update = "UPDATE users SET password = :password, pass_reset = NULL WHERE email = :email";
        $arr_update = array(":password" => $new_pass_md5, ":email" => $email);
        $db->exeNoneQuery($sql_update, $arr_update);

        echo "<div class='info'><h3>Khôi phục mật khẩu thành công!</h3>";
        echo "Mật khẩu mới của bạn chính là mã reset: <b>$token</b><br>";
        echo "<a href='index.php?mod=user&ac=login'>Đăng nhập ngay</a></div>";
    } else {
        echo "<div class='error'>Thông tin không chính xác hoặc mã reset đã hết hạn.</div>";
    }
}
?>