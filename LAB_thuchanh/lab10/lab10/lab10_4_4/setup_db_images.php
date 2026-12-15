<?php
include "config/config.php";
include "classes/Db.class.php";

$db = new Db();

// 1. Create book_images table
$sql = "CREATE TABLE IF NOT EXISTS book_images (
    img_id int(11) NOT NULL AUTO_INCREMENT,
    book_id varchar(50) NOT NULL,
    img_path varchar(255) NOT NULL,
    PRIMARY KEY (img_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;";

$db->exeNoneQuery($sql);
echo "Table 'book_images' created.<br>";

// 2. Migrate existing images from 'book' table to 'book_images'
$books = $db->exeQuery("SELECT book_id, img FROM book WHERE img != ''");

$count = 0;
foreach ($books as $b) {
    // Check if image already exists for this book in book_images to avoid duplicates if run multiple times
    $check = $db->exeQuery(
        "SELECT * FROM book_images WHERE book_id = :aid AND img_path = :img",
        array(":aid" => $b['book_id'], ":img" => $b['img'])
    );

    if (count($check) == 0) {
        $db->exeNoneQuery(
            "INSERT INTO book_images (book_id, img_path) VALUES (:book_id, :img_path)",
            array(":book_id" => $b['book_id'], ":img_path" => $b['img'])
        );
        $count++;
    }
}

echo "Migrated $count images to 'book_images' table.<br>";
