<?php
if (!defined("ROOT")) {
    echo "Err!";
    exit;
}
?>
<fieldset>
    <legend>Đăng ký thành viên</legend>
    <form id="register_form" action="index.php?mod=user&ac=do_register" method="post">
        <table align="center">
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" id="email" required></td>
            </tr>
            <tr>
                <td>Mật khẩu:</td>
                <td><input type="password" name="password" id="password" required></td>
            </tr>
            <tr>
                <td>Nhập lại mật khẩu:</td>
                <td><input type="password" name="re_password" required></td>
            </tr>
            <tr>
                <td>Họ tên:</td>
                <td><input type="text" name="name" required></td>
            </tr>
            <tr>
                <td>Địa chỉ:</td>
                <td><input type="text" name="address" required></td>
            </tr>
            <tr>
                <td>Điện thoại:</td>
                <td><input type="text" name="phone"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Đăng ký"></td>
            </tr>
        </table>
    </form>
</fieldset>

<script type="text/javascript">
    $(document).ready(function() {
        $("#register_form").validate({
            rules: {
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true,
                    minlength: 5
                },
                re_password: {
                    required: true,
                    equalTo: "#password"
                },
                name: "required",
                address: "required"
            },
            messages: {
                email: {
                    required: "Vui lòng nhập email",
                    email: "Email không đúng định dạng"
                },
                password: {
                    required: "Vui lòng nhập mật khẩu",
                    minlength: "Mật khẩu phải từ 5 ký tự trở lên"
                },
                re_password: {
                    required: "Vui lòng nhập lại mật khẩu",
                    equalTo: "Mật khẩu nhập lại không khớp"
                },
                name: "Vui lòng nhập họ tên",
                address: "Vui lòng nhập địa chỉ"
            }
        });
    });
</script>