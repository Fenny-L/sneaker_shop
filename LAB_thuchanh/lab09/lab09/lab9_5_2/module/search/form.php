<?php
$cats = $db->exeQuery("select * from category");
$pubs = $db->exeQuery("select * from publisher");
?>
<div class="search-form">
    <h3>Tìm kiếm nâng cao</h3>
    <form action="index.php" method="get">
        <input type="hidden" name="mod" value="search">
        <input type="hidden" name="ac" value="result">

        <table width="100%" border="0" cellspacing="5">
            <tr>
                <td>Tên sách:</td>
                <td><input type="text" name="book_name"></td>
            </tr>
            <tr>
                <td>Loại sách:</td>
                <td>
                    <select name="cat_id">
                        <option value="all">Tất cả</option>
                        <?php foreach ($cats as $r) { ?>
                            <option value="<?php echo $r['cat_id']; ?>">
                                <?php echo $r['cat_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nhà xuất bản:</td>
                <td>
                    <select name="pub_id">
                        <option value="all">Tất cả</option>
                        <?php foreach ($pubs as $r) { ?>
                            <option value="<?php echo $r['pub_id']; ?>">
                                <?php echo $r['pub_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Giá:</td>
                <td>
                    Từ <input type="number" name="min_price" value="0">
                    đến <input type="number" name="max_price" value="">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="submit" value="Tìm kiếm">
                </td>
            </tr>
        </table>
    </form>
</div>