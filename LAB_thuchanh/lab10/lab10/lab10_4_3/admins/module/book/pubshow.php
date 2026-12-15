<?php
$publisher = new Publisher();
$data = $publisher->getAll();
?>
<div class="tab-content default-tab" id="tab1">

    <div style="margin-bottom: 15px;">
        <form id="search_pub" action="index.php" method="get">
            <input type="hidden" name="mod" value="book">
            <input type="hidden" name="group" value="pub">
            <input type="hidden" name="ac" value="search">
            Tìm kiếm NXB: <input type="text" name="keyword" style="padding: 5px;">
            <input type="submit" value="Tìm kiếm" class="button">
        </form>
        <script type="text/javascript">
            $(document).ready(function() {
                $("#search_pub").validate({
                    rules: {
                        keyword: "required"
                    },
                    messages: {
                        keyword: "Nhập từ khóa tìm kiếm"
                    }
                });
            });
        </script>
    </div>

    <table>
        <thead>
            <tr>
                <th><input class="check-all" type="checkbox" /></th>
                <th>Mã NXB</th>
                <th>Tên Nhà Xuất Bản</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($data as $r) { ?>
                <tr>
                    <td><input type="checkbox" /></td>
                    <td><?php echo $r["pub_id"]; ?></td>
                    <td><a href="#" title="title"><?php echo $r["pub_name"]; ?></a></td>
                    <td>
                        <a href="index.php?mod=book&group=pub&ac=edit&id=<?php echo $r["pub_id"]; ?>" title="Edit"><img src="resources/images/icons/pencil.png" alt="Edit" /></a>&nbsp;&nbsp;
                        <a href="index.php?mod=book&group=pub&ac=delete&id=<?php echo $r["pub_id"]; ?>" title="Delete"><img src="resources/images/icons/cross.png" alt="Delete" /></a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>