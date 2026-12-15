<div class="checkout-form">
    <h3>Thông tin giao hàng</h3>
    <form action="index.php?mod=cart&ac=finish" method="post">
        <?php
        // Pre-fill data if user is logged in
        $name = "";
        $address = "";
        $phone = "";
        if (isset($_SESSION["user_login"])) {
            $user = $_SESSION["user_login"];
            $name = $user["name"];
            $address = $user["address"];
            $phone = $user["phone"];
        }
        ?>
        <table border="0" cellpadding="5">
            <tr>
                <td>Tên người nhận:</td>
                <td><input type="text" name="name" value="<?php echo $name; ?>" required style="width: 250px;"></td>
            </tr>
            <tr>
                <td>Địa chỉ:</td>
                <td><input type="text" name="address" value="<?php echo $address; ?>" required style="width: 250px;"></td>
            </tr>
            <tr>
                <td>Điện thoại:</td>
                <td><input type="text" name="phone" value="<?php echo $phone; ?>" required style="width: 250px;"></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Xác nhận thanh toán">
                </td>
            </tr>
        </table>
    </form>
</div>