<fieldset>
    <legend>Đăng nhập</legend>
    <form action="index.php?mod=user&ac=do_login" method="post">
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