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

//Biến $cart được tạo từ trang chủ index.php
$cart->show();
