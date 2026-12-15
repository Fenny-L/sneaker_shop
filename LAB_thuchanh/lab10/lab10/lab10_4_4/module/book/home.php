<?php
$list = $book->getRand(10);
?>
<div class="book-container">
    <?php
    foreach ($list as $r) {
    ?>
        <div class="book">
            <a href="index.php?mod=book&ac=detail&id=<?php echo $r["book_id"]; ?>">
                <div class="book-img">
                    <img src="image/book/<?php echo $r["img"]; ?>" />
                </div>
                <div class="book-title">
                    <?php echo $r["book_name"]; ?>
                </div>
            </a>
        </div>
    <?php
    }
    ?>
</div>