<?php
if (!defined("ROOT")) {
    echo "Err!";
    exit;
}

// Get Search Parameters
$book_name = getIndex("book_name", "");
$cat_id = getIndex("cat_id", "all");
$pub_id = getIndex("pub_id", "all");
$min_price = getIndex("min_price", "");
$max_price = getIndex("max_price", "");

// Get Data for Dropdowns
// Using $book object which is available in the scope (from module/book/index.php)
$cats = $book->exeQuery("select * from category");
$pubs = $book->exeQuery("select * from publisher");

?>
<div class="search-form">
    <h3>Tìm kiếm nâng cao</h3>
    <form action="index.php" method="get">
        <input type="hidden" name="mod" value="book">
        <input type="hidden" name="ac" value="search">
        <table border="0">
            <tr>
                <td>Tên sách:</td>
                <td><input type="text" name="book_name" value="<?php echo htmlspecialchars($book_name); ?>"></td>
            </tr>
            <tr>
                <td>Loại sách:</td>
                <td>
                    <select name="cat_id">
                        <option value="all">Tất cả</option>
                        <?php
                        foreach ($cats as $r) {
                            $selected = ($cat_id == $r["cat_id"]) ? 'selected' : '';
                            echo '<option value="' . $r["cat_id"] . '" ' . $selected . '>' . $r["cat_name"] . '</option>';
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nhà xuất bản:</td>
                <td>
                    <select name="pub_id">
                        <option value="all">Tất cả</option>
                        <?php
                        foreach ($pubs as $r) {
                            $selected = ($pub_id == $r["pub_id"]) ? 'selected' : '';
                            echo '<option value="' . $r["pub_id"] . '" ' . $selected . '>' . $r["pub_name"] . '</option>';
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Giá từ:</td>
                <td>
                    <input type="number" name="min_price" value="<?php echo htmlspecialchars($min_price); ?>">
                    đến
                    <input type="number" name="max_price" value="<?php echo htmlspecialchars($max_price); ?>">
                </td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" value="Tìm kiếm"></td>
            </tr>
        </table>
    </form>
</div>

<?php
// Search Logic
$sql = "select * from book where 1=1 ";
$arr = array();

if ($book_name != "") {
    $sql .= " and book_name like :book_name ";
    $arr[":book_name"] = "%" . $book_name . "%";
}

if ($cat_id != "all") {
    $sql .= " and cat_id = :cat_id ";
    $arr[":cat_id"] = $cat_id;
}

if ($pub_id != "all") {
    $sql .= " and pub_id = :pub_id ";
    $arr[":pub_id"] = $pub_id;
}

if ($min_price != "") {
    $sql .= " and price >= :min_price ";
    $arr[":min_price"] = $min_price;
}

if ($max_price != "") {
    $sql .= " and price <= :max_price ";
    $arr[":max_price"] = $max_price;
}

// Pagination Logic
$pageSize = 5; // Rows per page
$page = getIndex("page", 1);
if ($page < 1) $page = 1;

// Count Total Rows - Select count(*) 
$sql_count = "select count(*) as cnt " . substr($sql, strpos($sql, "from"));
$rows = $book->exeQuery($sql_count, $arr);
$totalRows = $rows[0]['cnt'];
$totalPages = ceil($totalRows / $pageSize);

// Append Limit
$start = ($page - 1) * $pageSize;
$sql .= " limit $start, $pageSize";

$list = $book->exeQuery($sql, $arr);

echo "<hr>";
echo "<div>Tìm thấy $totalRows kết quả.</div>";

// Display Results
foreach ($list as $r) {
?>
    <div class="book-item" style="border-bottom: 1px solid #ccc; padding: 10px; clear:both;">
        <div style="float:left; width: 100px;">
            <img src="image/book/<?php echo $r["img"]; ?>" width="80">
        </div>
        <div style="float:left;">
            <b><?php echo $r["book_name"]; ?></b><br>
            Giá: <?php echo number_format($r["price"]); ?> VND<br>
            Publisher ID: <?php echo $r["pub_id"]; ?> | Cat ID: <?php echo $r["cat_id"]; ?>
            <br>
            <a href="index.php?mod=book&ac=detail&id=<?php echo $r["book_id"]; ?>">Chi tiết</a>
        </div>
        <div style="clear:both;"></div>
    </div>
<?php
}

// Display Pagination
if ($totalPages > 1) {
    echo "<div class='pagination' style='margin-top:20px; text-align:center;'>Trang: ";
    for ($i = 1; $i <= $totalPages; $i++) {
        // Build link preserving other parameters
        $link = "index.php?mod=book&ac=search&book_name=" . urlencode($book_name)
            . "&cat_id=$cat_id&pub_id=$pub_id&min_price=$min_price&max_price=$max_price&page=$i";

        if ($i == $page) {
            echo "<b>$i</b> ";
        } else {
            echo "<a href='$link'>$i</a> ";
        }
    }
    echo "</div>";
}
?>