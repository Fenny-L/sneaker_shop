<?php
if (!defined("ROOT")) {
    echo "Err!";
    exit;
}
?>
<fieldset>
    <legend>Quên mật khẩu</legend>
    <form action="index.php?mod=user&ac=do_forgot" method="post">
        <table align="center">
            <tr>
                <td>Nhập email của bạn:</td>
                <td><input type="email" name="email" required placeholder="email@example.com" size="30"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Gửi yêu cầu"></td>
            </tr>
        </table>
    </form>
</fieldset>

<?php
$ac = Utils::getIndex("ac");
if ($ac == "do_forgot") {
    $email = $_POST["email"];
    $sql = "SELECT * FROM users WHERE email = :email";
    $arr = array(":email" => $email);
    $user = $db->exeQuery($sql, $arr);

    if (count($user) > 0) {
        $rand_pass = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 8);

        // Update DB
        $sql_update = "UPDATE users SET pass_reset = :pass_reset WHERE email = :email";
        $arr_update = array(":pass_reset" => $rand_pass, ":email" => $email);
        $db->exeNoneQuery($sql_update, $arr_update);

        // Send Email
        include ROOT . "/lib/PHPMailer/PHPMailerAutoload.php";
        $mail = new PHPMailer();
        $mail->IsSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->Port = 465;
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = 'ssl';
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        $mail->Username = "hieushadow1234@gmail.com";
        $mail->Password = "jryp nsgz vqoi vyvk";
        $mail->From = "hieushadow1234@gmail.com";
        $mail->FromName = "BookStore Online";
        $mail->AddAddress($email);
        $mail->IsHTML(true);
        $mail->Subject = "BookStore - Khoi phuc mat khau";

        $link = BASE_URL . "index.php?mod=user&ac=reset";
        $body = "Chào bạn,<br>Mật khẩu reset của bạn là: <b>$rand_pass</b><br>";
        $body .= "Vui lòng click vào link sau và nhập mật khẩu trên để đặt lại mật khẩu của bạn:<br>";
        $body .= "<a href='$link'>$link</a>";

        $mail->Body = $body;

        if ($mail->Send()) {
            echo "<div class='info'>Đã gửi email khôi phục. Vui lòng kiểm tra hộp thư.</div>";
        } else {
            echo "<div class='error'>Lỗi gửi mail: " . $mail->ErrorInfo . "</div>";
        }
    } else {
        echo "<div class='error'>Email không tồn tại trong hệ thống.</div>";
    }
}
?>