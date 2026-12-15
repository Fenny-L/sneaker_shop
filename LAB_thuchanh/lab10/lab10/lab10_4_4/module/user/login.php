<fieldset>
    <legend>Đăng nhập</legend>
    <form id="login_form" action="index.php?mod=user&ac=do_login" method="post">
        <table align="center">
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td>Mật khẩu:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="Đăng nhập">
                    <a href="index.php?mod=user&ac=forgot">Quên mật khẩu?</a>
                </td>
            </tr>
        </table>
    </form>
</fieldset>

<script type="text/javascript">
    $(document).ready(function() {
        $("#login_form").validate({
            rules: {
                email: {
                    required: true,
                    email: true
                },
                password: "required"
            },
            messages: {
                email: {
                    required: "Vui lòng nhập email",
                    email: "Email không đúng định dạng"
                },
                password: "Vui lòng nhập mật khẩu"
            }
        });
    });
</script>