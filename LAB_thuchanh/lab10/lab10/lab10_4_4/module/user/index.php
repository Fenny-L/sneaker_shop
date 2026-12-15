<?php
$ac = getIndex("ac");
if ($ac == "sendmail") {
?>
	<fieldset>
		<legend>Gửi email - PhpMailer</legend>
		<form id="sendmail_form" method="post" action="index.php?mod=user&ac=dosendmail">
			<table>
				<tr>
					<td colspan="2">Nhập thông tin gửi email</td>
				</tr>
				<tr>
					<td> Email nhận</td>
					<td> <input name="email" id="email" type="text" /></td>
				</tr>
				<tr>
					<td>Nội dung</td>
					<td>
						<textarea name="message" id="message" rows="15" cols="40"></textarea>
					</td>
				</tr>
				<tr>
					<td colspan="2" align="center"> <input type="submit" value="Submit" /></td>
				</tr>
			</table>
		</form>
		<script>
			$(document).ready(function() {
				$("#sendmail_form").validate({
					rules: {
						email: {
							required: true,
							email: true
						},
						message: "required"
					},
					messages: {
						email: "Vui lòng nhập email hợp lệ",
						message: "Vui lòng nhập nội dung"
					}
				});
			});
		</script>
	</fieldset>
<?php
}
if ($ac == "dosendmail") {
	include ROOT . "/lib/PHPMailer/PHPMailerAutoload.php";
	$mail = new PHPMailer();
	$mail->IsSMTP(); // set mailer to use SMTP
	$mail->Host = "smtp.gmail.com"; // specify main and backup server
	$mail->Port = 465; // set the port to use
	$mail->SMTPAuth = true; // turn on SMTP authentication
	$mail->SMTPSecure = 'ssl';
	$mail->SMTPOptions = array(
		'ssl' => array(
			'verify_peer' => false,
			'verify_peer_name' => false,
			'allow_self_signed' => true
		)
	);
	$mail->Username = "hieushadow1234@gmail.com"; // Thay bằng địa chỉ Gmail của bạn
	$mail->Password = "jryp nsgz vqoi vyvk"; // Thay bằng Mật khẩu ứng dụng (App Password) - KHÔNG PHẢI mật khẩu đăng nhập Gmail
	$from = "hieushadow1234@gmail.com"; // Khi người sử dụng bấm reply sẽ gửi đến email này
	$to = $_REQUEST["email"]; // Email người nhận (email thực)
	$name = "Test Send mail"; // Tên người nhận
	$mail->From = $from;
	$mail->FromName = "Bookstore online"; // Tên người gửi 
	$mail->AddAddress($to, $name);
	$mail->AddReplyTo($from, "Phong cham soc khach hang");
	$mail->WordWrap = 50; // set word wrap
	$mail->IsHTML(true); // send as HTML
	$mail->Subject = "Tin khuyen mai!";
	$mail->Body = "Khuyen mai ." . $_REQUEST["message"] . "<hr> Chi tiet xem tai: <a href='" . BASE_URL . "'>" . BASE_URL . "</a>";
	$mail->SMTPDebug = 2;
	if (!$mail->Send()) {
		echo "<h3>Err: " . $mail->ErrorInfo . '</h3>';
	} else {
		echo "<h3>Send mail thành công</h3>";
	}
}

if ($ac == "finish") {
	echo "Thong bao";
}

if ($ac == "forgot" || $ac == "do_forgot") {
	include ROOT . "/module/user/forgot_pass.php";
}

if ($ac == "reset" || $ac == "do_reset") {
	include ROOT . "/module/user/reset_pass.php";
}

if ($ac == "login") {
	include ROOT . "/module/user/login.php";
}

if ($ac == "do_login") {
	$email = $_POST["email"];
	$password = md5($_POST["password"]);

	$sql = "SELECT * FROM users WHERE email = :email AND password = :password";
	$arr = array(":email" => $email, ":password" => $password);
	$user = $db->exeQuery($sql, $arr);

	if (count($user) > 0) {
		$_SESSION["user_login"] = $user[0];
		echo "<div class='info'><h3>Đăng nhập thành công!</h3>";
		echo "Xin chào " . $user[0]["name"] . "<br>";
		echo "<a href='index.php'>Về trang chủ</a></div>";
	} else {
		echo "<div class='error'>Email hoặc mật khẩu không đúng. <a href='index.php?mod=user&ac=login'>Thử lại</a></div>";
	}
}

if ($ac == "register") {
	include ROOT . "/module/user/register.php";
}

if ($ac == "do_register") {
	$email = $_POST["email"];
	$password = md5($_POST["password"]);
	$name = $_POST["name"];
	$address = $_POST["address"];
	$phone = $_POST["phone"];

	// Check if email exists
	$sql_check = "SELECT * FROM users WHERE email = :email";
	$user_check = $db->exeQuery($sql_check, array(":email" => $email));

	if (count($user_check) > 0) {
		echo "<div class='error'>Email đã tồn tại. <a href='javascript:history.back()'>Quay lại</a></div>";
	} else {
		$sql = "INSERT INTO users(email, password, name, address, phone) VALUES(:email, :password, :name, :address, :phone)";
		$arr = array(":email" => $email, ":password" => $password, ":name" => $name, ":address" => $address, ":phone" => $phone);
		$db->exeNoneQuery($sql, $arr);
		echo "<div class='info'>Đăng ký thành công! <a href='index.php?mod=user&ac=login'>Đăng nhập ngay</a></div>";
	}
}
?>