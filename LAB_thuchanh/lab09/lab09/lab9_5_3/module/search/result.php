<?php
$book = new Book();

$criteria = array();
$criteria['book_name'] = getIndex("book_name", "");
$criteria['cat_id'] = getIndex("cat_id", "all");
$criteria['pub_id'] = getIndex("pub_id", "all");
$criteria['min_price'] = getIndex("min_price", 0);
$criteria['max_price'] = getIndex("max_price", "");

$page = getIndex("page", 1);
$pageSize = 5; // Defined inline or in config

$list = $book->search($criteria, $page, $pageSize);
$total = $book->getSearchCount($criteria);
$totalPage = ceil($total / $pageSize);
?>

<div class="search-result">
    <h3>Kết quả tìm kiếm</h3>
    <p>Tìm thấy <?php echo $total; ?> sách.</p>

    <div class="book-list">
        <?php
        foreach ($list as $r) {
        ?>
            <div class="book">
                <div class="book-info">
                    <h4><?php echo $r["book_name"]; ?></h4>
                    <p>Giá: <?php echo number_format($r["price"]); ?> VNĐ</p>
                    <a href="index.php?mod=book&ac=detail&id=<?php echo $r["book_id"]; ?>">Chi tiết</a>
                    <a href="index.php?mod=cart&ac=add&id=<?php echo $r["book_id"]; ?>">Mua hàng</a>
                </div>
            </div>
        <?php
        }
        ?>
    </div>

    <div class="pagination">
        <?php
        $url = "index.php?mod=search&ac=result&book_name=" . $criteria['book_name'] .
            "&cat_id=" . $criteria['cat_id'] . "&pub_id=" . $criteria['pub_id'] .
            "&min_price=" . $criteria['min_price'] . "&max_price=" . $criteria['max_price'];

        if ($page > 1) {
            echo "<a href='$url&page=" . ($page - 1) . "'>&laquo; Previous</a> ";
        }

        for ($i = 1; $i <= $totalPage; $i++) {
            if ($i == $page) echo "<b>$i</b> ";
            else echo "<a href='$url&page=$i'>$i</a> ";
        }

        if ($page < $totalPage) {
            echo "<a href='$url&page=" . ($page + 1) . "'>Next &raquo;</a> ";
        }
        ?>
    </div>
</div>

<style>
    .pagination a,
    .pagination b {
        padding: 5px 10px;
        border: 1px solid #ccc;
        margin: 2px;
        text-decoration: none;
    }

    .pagination b {
        background: #333;
        color: #fff;
    }
</style>