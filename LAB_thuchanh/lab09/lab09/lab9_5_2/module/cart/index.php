<?php
$ac = getIndex("ac");

if ($ac == "add") {
	$quantity = getIndex("quantity", 1);
	$id = getIndex("id");
	$cart->add($id, $quantity);
}

if ($ac == "delete") {
	$id = getIndex("id");
	$cart->remove($id);
	echo "<script language=javascript>window.location='index.php?mod=cart';</script>";
}

if ($ac == "edit") {
	if (isset($_POST['qty'])) {
		foreach ($_POST['qty'] as $id => $quantity) {
			$cart->edit($id, $quantity);
		}
	}
	echo "<script language=javascript>window.location='index.php?mod=cart';</script>";
}

if ($ac == "checkout") {
	if (!isset($_SESSION["user_login"])) {
		echo "<script language=javascript>
            alert('Vui lòng đăng nhập để thanh toán!');
            window.location='index.php?mod=user&ac=login';
        </script>";
		exit;
	}
	include "module/cart/checkout.php";
}

if ($ac == "finish") {
	if (!isset($_SESSION["user_login"])) {
		echo "<script language='javascript'>window.location='index.php?mod=user&ac=login';</script>";
		exit;
	}

	$name = postIndex("name");
	$address = postIndex("address");
	$phone = postIndex("phone");
	$email = $_SESSION["user_login"]["email"];
	$order_date = date("Y-m-d H:i:s");
	$order_id = date("YmdHis") . "_" . rand(1000, 9999);
	$status = 0;

	// Insert order
	$sql = "INSERT INTO `order` (order_id, email, order_date, consignee_name, consignee_add, consignee_phone, status) 
            VALUES ('$order_id', '$email', '$order_date', '$name', '$address', '$phone', $status)";

	$db->exeQuery($sql);

	// Insert details
	$items = $_SESSION["cart"];
	foreach ($items as $book_id => $qty) {
		$sql_price = "SELECT price FROM book WHERE book_id = '$book_id'";
		$rows = $db->exeQuery($sql_price);
		if (count($rows) > 0) {
			$price = $rows[0]['price'];
			$sql_detail = "INSERT INTO `order_detail` (order_id, book_id, quantity, price) 
                           VALUES ('$order_id', '$book_id', $qty, $price)";
			$db->exeQuery($sql_detail);
		}
	}

	// Clear cart
	$cart->clear();

	echo "<script language='javascript'>
        alert('Đặt hàng thành công! Mã đơn hàng: $order_id');
        window.location='index.php';
    </script>";
}

// Show cart only if not in checkout flow
if ($ac != "checkout" && $ac != "finish") {
	//Biến $cart được tạo từ trang chủ index.php
	$cart->show();
	echo '<div style="text-align: right; margin-top: 10px;">
        <a href="index.php?mod=cart&ac=checkout">
            <button style="padding: 10px 20px; font-weight: bold; background: #4CAF50; color: white; border: none; cursor: pointer;">Thanh Toán</button>
        </a>
    </div>';
}
