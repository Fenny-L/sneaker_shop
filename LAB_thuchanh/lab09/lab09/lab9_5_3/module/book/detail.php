<?php
if (!defined("ROOT")) exit("Err!");
$id = getIndex("id", "");
$r = $book->getDetail($id);

if (!$r) {
    echo "Không tìm thấy sách!";
} else {
?>
    <div class="book-detail">
        <h3><?php echo $r["book_name"]; ?></h3>
        <div style="float: left; width: 30%; margin-right: 20px;">
            <img src="image/book/<?php echo $r["img"]; ?>" width="100%">
        </div>
        <div style="float: left; width: 60%;">
            <p><b>Mã sách:</b> <?php echo $r["book_id"]; ?></p>
            <p><b>Giá:</b> <?php echo number_format($r["price"]); ?> VNĐ</p>
            <p><b>Mô tả:</b><br><?php echo $r["description"]; ?></p>
            <p>
                <a href="index.php?mod=cart&ac=add&id=<?php echo $r["book_id"]; ?>">Thêm vào giỏ hàng</a>
            </p>
        </div>
        <div style="clear: both;"></div>
    </div>
<?php
}
?>