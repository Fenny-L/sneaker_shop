<a href="index.php">Home</a>&nbsp;&nbsp;&nbsp;
<a href="#">Tin tức</a>&nbsp;&nbsp;&nbsp;
<a href="#">Sản Phẩm</a>&nbsp;&nbsp;&nbsp;
<a href="index.php?mod=search">Tìm kiếm nâng cao</a>&nbsp;&nbsp;&nbsp;
<a href="index.php?mod=cart">Giỏ hàng (<span id="cart_sumary"><?php echo  $cart->getNumItem();
                                                                ?></span>)</a>&nbsp;&nbsp;&nbsp;
<a href="index.php?mod=book&ac=search">Tìm kiếm nâng cao</a>&nbsp;&nbsp;&nbsp;
<?php
if (isset($_SESSION["user_login"])) {
    echo "Xin chào " . $_SESSION["user_login"]["name"] . " | <a href='index.php?mod=user&ac=logout'>Đăng xuất</a>";
} else {
    echo "<a href='index.php?mod=user&ac=login'>Đăng nhập</a>";
}
?>