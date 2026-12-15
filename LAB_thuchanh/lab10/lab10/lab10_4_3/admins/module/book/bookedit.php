<?php
$id = Utils::getIndex("id");
$book = new Book();
$r = $book->getDetail($id);
$ac2 = "saveEdit";
$info = "Sửa thông tin sách";

if (!$r) { // Khong co -> them moi
    $ac2 = "saveAdd";
    $info = "Thêm sách mới";
    $r = array(
        "book_id" => "",
        "book_name" => "",
        "price" => "",
        "description" => "",
        "pub_id" => "",
        "cat_id" => "",
        "img" => ""
    );
}

// Lay danh sach loai sach va nxb de hien thi select box
$category = new Category();
$cats = $category->getAll();

$publisher = new Publisher(); // Assuming Publisher class exists
$pubs = $publisher->getAll();
?>

<form id="book_form" action="index.php?mod=book&ac=<?php echo $ac2; ?>" method="post" enctype="multipart/form-data">
    <fieldset>
        <legend><?php echo $info; ?></legend>
        <table width="100%" border="1" cellspacing="3">
            <tr>
                <td width="20%">Mã sách (Tự động)</td>
                <td width="80%"><input type="text" name="book_id" value="<?php echo $r["book_id"]; ?>" readonly size="10" /></td>
            </tr>
            <tr>
                <td>Tên sách</td>
                <td><input type="text" name="book_name" value="<?php echo $r["book_name"]; ?>" required size="50" /></td>
            </tr>
            <tr>
                <td>Giá</td>
                <td><input type="text" name="price" value="<?php echo $r["price"]; ?>" required size="20" /> VNĐ</td>
            </tr>
            <tr>
                <td>Loại sách</td>
                <td>
                    <select name="cat_id">
                        <?php
                        foreach ($cats as $c) {
                            $selected = ($c["cat_id"] == $r["cat_id"]) ? "selected" : "";
                            echo "<option value='" . $c["cat_id"] . "' $selected>" . $c["cat_name"] . "</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nhà xuất bản</td>
                <td>
                    <select name="pub_id">
                        <?php
                        foreach ($pubs as $p) {
                            $selected = ($p["pub_id"] == $r["pub_id"]) ? "selected" : "";
                            echo "<option value='" . $p["pub_id"] . "' $selected>" . $p["pub_name"] . "</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Hình ảnh</td>
                <td>
                    <?php if ($r["img"] != "") { ?>
                        <img src="../../image/book/<?php echo $r["img"]; ?>" width="100" /><br>
                    <?php } ?>
                    <input type="file" name="img" />
                </td>
            </tr>
            <tr>
                <td>Mô tả</td>
                <td>
                    <textarea name="description" cols="60" rows="10"><?php echo $r["description"]; ?></textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="reset" value="Đặt lại">
                    <input type="submit" value="Thực Hiện">
                </td>
            </tr>
        </table>
    </fieldset>
</form>

<script type="text/javascript">
    $(document).ready(function() {
        $("#book_form").validate({
            rules: {
                book_name: "required",
                price: {
                    required: true,
                    number: true
                },
                description: "required"
            },
            messages: {
                book_name: "Tên sách không được để trống",
                price: {
                    required: "Giá không được để trống",
                    number: "Giá phải là số"
                },
                description: "Mô tả không được để trống"
            }
        });
    });
</script>