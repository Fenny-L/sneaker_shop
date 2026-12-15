<?php
include "config/config.php";
include "classes/Db.class.php";

$db = new Db();

// 1. Clear current images
$db->exeNoneQuery("TRUNCATE TABLE book_images");
echo "Cleared old images.<br>";

// 2. Get all books
$books = $db->exeQuery("SELECT book_id, cat_id, img FROM book");

$total_added = 0;

foreach ($books as $b) {
    $book_id = $b['book_id'];
    $cat_id = $b['cat_id'];
    $main_img = $b['img'];

    if (empty($main_img)) continue;

    // Tracker for images used for THIS book
    $used_images = array();
    $used_images[] = $main_img; // Add main image to tracker

    // A. Add Main Image to DB
    $db->exeNoneQuery(
        "INSERT INTO book_images (book_id, img_path) VALUES (:book_id, :img_path)",
        array(":book_id" => $book_id, ":img_path" => $main_img)
    );
    $total_added++;

    // B. Get candidates from SAME CATEGORY
    // Fetch more candidates (10) to ensure we find distinct ones
    $candidates = $db->exeQuery(
        "SELECT img FROM book WHERE cat_id = :cat_id AND book_id != :book_id AND img != '' ORDER BY RAND() LIMIT 10",
        array(":cat_id" => $cat_id, ":book_id" => $book_id)
    );

    $extras_count = 0;
    foreach ($candidates as $c) {
        $img_candidate = $c['img'];

        // Strict check: Only add if NOT already used for this book
        if (!in_array($img_candidate, $used_images)) {
            $db->exeNoneQuery(
                "INSERT INTO book_images (book_id, img_path) VALUES (:book_id, :img_path)",
                array(":book_id" => $book_id, ":img_path" => $img_candidate)
            );

            $used_images[] = $img_candidate;
            $total_added++;
            $extras_count++;
        }

        if ($extras_count >= 2) break; // Stop after adding 2 extras
    }
}

echo "Successfully populated 'book_images' with UNIQUE unrelated images.<br>";
echo "Total records: $total_added";
