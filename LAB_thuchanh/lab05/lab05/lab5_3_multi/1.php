<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Lab 5.3 - Upload Nhiều Hình</title>
    <style>
        fieldset { width: 50%; margin: 50px auto; }
        table { margin: auto; }
    </style>
</head>
<body>
    <fieldset>
        <legend>Nhập thông tin (Upload nhiều hình)</legend>
        <form action="2.php" method="post" enctype="multipart/form-data">
            <table align="center">
                <tr>
                    <td>Nhập tên:</td>
                    <td><input type="text" name="ten"></td>
                </tr>
                <tr>
                    <td>Giới tính:</td>
                    <td>
                        <input type="radio" name="gt" value="1" checked="checked">Nam
                        <input type="radio" name="gt" value="0">Nữ
                    </td>
                </tr>
                <tr>
                    <td>Hình ảnh:</td>
                    <td>
                        <input type="file" name="hinh[]" multiple="multiple">
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="submit" name="submit">
                    </td>
                </tr>
            </table>
        </form>
    </fieldset>
</body>
</html>