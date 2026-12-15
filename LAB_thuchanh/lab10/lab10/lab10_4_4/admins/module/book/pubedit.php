<?php
$id = Utils::getIndex("id"); // Using 'id' for consistency with index.php routing logic
$publisher = new Publisher();
$r = $publisher->getById($id);
$ac2 = "saveEdit";
$info = "Sửa Nhà xuất bản";
if (!$r) //khong co -> them moi
{
    $ac2 = "saveAdd";
    $info = "Thêm Mới Nhà xuất bản";
    $r["pub_id"] = "";
    $r["pub_name"] = "";
}
?>
<form id="pub_form" action="index.php?mod=book&group=pub&ac=<?php echo $ac2; ?>" method="post">
    <fieldset>
        <legend><?php echo $info; ?></legend>
        <table width="100%" border="1" cellspacing="3">
            <tr>
                <td width="20%">Mã NXB</td>
                <td width="80%"><input type="text" name="pub_id" value="<?php echo $r["pub_id"]; ?>" <?php if ($ac2 == "saveEdit") echo "readonly"; ?> required></td>
            </tr>
            <tr>
                <td>Tên NXB</td>
                <td><input type="text" name="pub_name" value="<?php echo $r["pub_name"]; ?>" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="Reset" value="Đặt lại">
                    <input type="submit" value="Thực Hiện">
                </td>
            </tr>
        </table>
    </fieldset>
</form>

<script type="text/javascript">
    $(document).ready(function() {
        $("#pub_form").validate({
            rules: {
                pub_id: "required",
                pub_name: "required"
            },
            messages: {
                pub_id: "Vui lòng nhập mã NXB",
                pub_name: "Vui lòng nhập tên NXB"
            }
        });
    });
</script>