<?php
$newsObj = new News();
$id = isset($_GET['id']) ? $_GET['id'] : '';

// 1. Lấy chi tiết tin
$item = $newsObj->getDetail($id);

if ($item) {
    // 2. Hiển thị nội dung
    ?>
    <div class="news-detail">
        <h2><?php echo $item['title']; ?></h2>
        <div class="news-meta" style="color:#666; font-size:0.9em; margin-bottom:10px;">
            Ngày đăng: <?php echo isset($item['date']) ? $item['date'] : 'Mới cập nhật'; ?>
        </div>
        
        <div class="news-content">
            <img src="image/news/<?php echo $item['img']; ?>" style="display:block; margin: 10px auto; max-width: 100%;" />
            <p style="text-align:justify; line-height: 1.5;">
                <?php echo $item['content']; ?>
            </p>
        </div>
        
        <hr>
        <a href="index.php?mod=news">Quay lại danh sách tin</a>
    </div>
    <?php
} else {
    echo "<p>Tin tức không tồn tại hoặc đã bị xóa.</p>";
}
?>