<?php
$newsObj = new News(); // Khởi tạo đối tượng
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1; // Lấy trang hiện tại

// 1. Lấy dữ liệu
$listNews = $newsObj->getAll($page);
$totalNews = $newsObj->countAll();
$totalPages = ceil($totalNews / $newsObj->pageSize);

echo "<h3>Tin tức mới nhất</h3>";

// 2. Hiển thị danh sách
foreach ($listNews as $n) {
    ?>
    <div class="news-item" style="margin-bottom: 20px; border-bottom: 1px dashed #ccc; padding-bottom: 10px;">
        <div style="float:left; margin-right: 15px;">
            <img src="image/news/<?php echo $n['img']; ?>" width="100" />
        </div>
        
        <div>
            <a href="index.php?mod=news&ac=detail&id=<?php echo $n['id']; ?>" style="font-weight:bold; font-size:16px;">
                <?php echo $n['title']; ?>
            </a>
            <p><?php echo $n['content']; // Hoặc hiển thị cột tóm tắt nếu có ?></p>
            <div style="clear:both;"></div>
        </div>
    </div>
    <?php
}

// 3. Hiển thị phân trang
echo "<div class='pagination'>Trang: ";
for ($i = 1; $i <= $totalPages; $i++) {
    $style = ($i == $page) ? "color:red; font-weight:bold;" : "";
    echo "<a href='index.php?mod=news&page=$i' style='$style'>$i</a> ";
}
echo "</div>";
?>