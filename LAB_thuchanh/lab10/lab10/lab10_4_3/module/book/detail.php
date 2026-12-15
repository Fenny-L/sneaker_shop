<?php
if (!defined("ROOT")) {
    echo "Err!";
    exit;
}
$id = Utils::getIndex("id"); // Get book ID from URL
$r = $book->getDetail($id); // Fetch book detail

if (!$r) {
    echo "<h3>Sách không tồn tại!</h3>";
} else {
?>
    <div class="book_detail">
        <h1><?php echo $r["book_name"]; ?></h1>

        <!-- Image Slider -->
        <!-- Image Slider -->
        <div class="slider-container" style="width: 300px; margin: 20px auto;">
            <div class="slider-item">
                <img src="image/book/<?php echo $r["img"]; ?>" width="100%" alt="<?php echo $r["book_name"]; ?>" />
            </div>

            <?php
            // Get 2 related books from same category
            $related_books = $book->getRelated($r["cat_id"], $r["book_id"], 2);
            foreach ($related_books as $rb) {
            ?>
                <div class="slider-item">
                    <img src="image/book/<?php echo $rb["img"]; ?>" width="100%" alt="<?php echo $rb["book_name"]; ?>" title="Sách liên quan: <?php echo $rb["book_name"]; ?>" />
                </div>
            <?php
            }
            ?>
        </div>

        <div class="info">
            <p><strong>Mã sách:</strong> <?php echo $r["book_id"]; ?></p>
            <p><strong>Giá:</strong> <?php echo number_format($r["price"]); ?> VNĐ</p>
            <p><strong>Nhà xuất bản:</strong> <?php echo $r["pub_name"]; ?></p>
            <p><strong>Loại sách:</strong> <?php echo $r["cat_name"]; ?></p>
            <p><strong>Mô tả:</strong> <br /><?php echo $r["description"]; ?></p>

            <p style="margin-top: 20px;">
                <a href="index.php?mod=cart&ac=add&id=<?php echo $r["book_id"]; ?>" style="background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                    Thêm vào giỏ hàng
                </a>
            </p>
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.slider-container').slick({
                dots: true,
                infinite: true,
                speed: 500,
                autoplay: true,
                autoplaySpeed: 2000,
                fade: true,
                cssEase: 'linear'
            });
        });
    </script>

    <style>
        /* Simple styling for slider dots */
        .slick-dots li button:before {
            font-size: 10px;
        }
    </style>
<?php
}
?>