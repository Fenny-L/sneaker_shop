<?php
$cart = new Cart();
$book = new Book();
$ac = Utils::getIndex("ac", "show");

if ($ac == "add") {
    $quantity = Utils::getIndex("quantity", 1);
    $id = Utils::getIndex("id");
    $cart->add($id, $quantity);
    // Redirect to cart view after adding
    echo "<script>window.location.href='index.php?mod=cart';</script>";
}

if ($ac == "remove") {
    $id = Utils::getIndex("id");
    $cart->remove($id);
    echo "<script>window.location.href='index.php?mod=cart';</script>";
}

if ($ac == "finish") {
    $email = $_POST["email"];

    // Prepare email content
    $content = "<h1>Thông tin đơn hàng</h1>";
    $content .= "<table border='1' cellspacing='0' cellpadding='5' width='100%'>";
    $content .= "<tr><th>Tên sách</th><th>Giá</th><th>Số lượng</th><th>Thành tiền</th></tr>";

    $cart_items = $_SESSION["cart"];
    $total = 0;
    foreach ($cart_items as $id => $quantity) {
        $r = $book->getDetail($id);
        $subtotal = $r["price"] * $quantity;
        $total += $subtotal;
        $content .= "<tr>";
        $content .= "<td>" . $r["book_name"] . "</td>";
        $content .= "<td>" . number_format($r["price"]) . " VNĐ</td>";
        $content .= "<td>" . $quantity . "</td>";
        $content .= "<td>" . number_format($subtotal) . " VNĐ</td>";
        $content .= "</tr>";
    }
    $content .= "<tr><td colspan='3' align='right'><strong>Tổng cộng</strong></td><td><strong>" . number_format($total) . " VNĐ</strong></td></tr>";
    $content .= "</table>";

    // Use PHPMailer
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
    // Credentials copied from lab10_1/lab10_3
    $mail->Username = "hieushadow1234@gmail.com";
    $mail->Password = "jryp nsgz vqoi vyvk";

    $mail->From = "hieushadow1234@gmail.com";
    $mail->FromName = "BookStore Online";
    $mail->AddAddress($email);
    $mail->IsHTML(true);
    $mail->Subject = "Xác nhận đơn hàng từ BookStore";
    $mail->Body = "Chào bạn,<br>Cảm ơn bạn đã đặt hàng. Dưới đây là thông tin chi tiết:<br>" . $content;

    if ($mail->Send()) {
        $cart->__destruct(); // Save cart logic, but actually we want to empty it
        unset($_SESSION["cart"]);
        echo "<div class='info'><h3>Đặt hàng thành công! Vui lòng kiểm tra email.</h3><a href='index.php'>Tiếp tục mua sắm</a></div>";
    } else {
        echo "<div class='error'>Lỗi gửi mail: " . $mail->ErrorInfo . "</div>";
    }
}

if ($ac == "show") {
    if (!isset($_SESSION["cart"]) || count($_SESSION["cart"]) == 0) {
        echo "<div class='info'>Giỏ hàng trống.<br><a href='index.php'>Quay lại mua sắm</a></div>";
    } else {
?>
        <div class="cart-container">
            <h1>Giỏ hàng của bạn</h1>
            <table width="100%" border="1" cellspacing="0" cellpadding="5">
                <tr bgcolor="#eee">
                    <th>Hình ảnh</th>
                    <th>Tên sách</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th>Xóa</th>
                </tr>
                <?php
                $total = 0;
                foreach ($_SESSION["cart"] as $id => $quantity) {
                    $r = $book->getDetail($id);
                    $subtotal = $r["price"] * $quantity;
                    $total += $subtotal;
                ?>
                    <tr>
                        <td align="center"><img src="image/book/<?php echo $r["img"]; ?>" width="50"></td>
                        <td><?php echo $r["book_name"]; ?></td>
                        <td><?php echo number_format($r["price"]); ?></td>
                        <td align="center"><?php echo $quantity; ?></td>
                        <td><?php echo number_format($subtotal); ?></td>
                        <td align="center"><a href="index.php?mod=cart&ac=remove&id=<?php echo $id; ?>" style="color: red;">[Xóa]</a></td>
                    </tr>
                <?php
                }
                ?>
                <tr>
                    <td colspan="4" align="right"><strong>Tổng thành tiền:</strong></td>
                    <td><strong><?php echo number_format($total); ?> VNĐ</strong></td>
                    <td></td>
                </tr>
            </table>

            <div style="margin-top: 30px;">
                <h3>Thông tin thanh toán</h3>
                <form action="index.php?mod=cart&ac=finish" method="post" id="checkout_form">
                    <table cellpadding="5">
                        <tr>
                            <td>Email nhận hàng:</td>
                            <td><input type="email" name="email" required placeholder="Nhập email của bạn" style="width: 250px; padding: 5px;"></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td><input type="submit" value="Xác nhận đặt hàng" style="background: #007bff; color: white; padding: 10px 20px; border: none; cursor: pointer;"></td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
<?php
    }
}
?>