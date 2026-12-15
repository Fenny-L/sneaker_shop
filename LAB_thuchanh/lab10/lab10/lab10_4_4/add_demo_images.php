<?php
include "config/config.php";
include "classes/Db.class.php";

$db = new Db();

// 0. List of all available images in the directory
$all_images = array(
    "20131025144855-4.jpg", "Anh banner 1-600x470.jpg", "td01.jpg", "td02.gif", 
    "td03.jpg", "td04.jpg", "td05.jpg", "td06.jpg", "th01.gif", "th02.jpg", 
    "th03.jpg", "th04.jpg", "th05.jpg", "th06.jpg", "th07.jpg", "th08.jpg", 
    "th09.jpg", "th10.jpg", "th11.jpg", "th12.jpg", "th13.gif", "th14.jpg", 
    "th15.jpg", "th16.jpg", "th17.jpg", "th18.jpg", "vh26.jpg"
);

// 1. Clear current images to start fresh
$db->exeNoneQuery("TRUNCATE TABLE book_images");
echo "Cleared old images.<br>";

// 2. Get all books
$books = $db->exeQuery("SELECT book_id, img FROM book");

$total_added = 0;

foreach ($books as $b) {
    $book_id = $b['book_id'];
    $main_img = $b['img'];

    if (empty($main_img)) continue;

    // A. Add Main Image
    $db->exeNoneQuery("INSERT INTO book_images (book_id, img_path) VALUES (:book_id, :img_path)", 
            array(":book_id" => $book_id, ":img_path" => $main_img));
    $total_added++;

    // B. Add 2 Random DIFFERENT Images
    $random_keys = array_rand($all_images, 5); // Pick 5 random keys to be safe
    $added_count = 0;
    
    foreach ($random_keys as $key) {
        if ($added_count >= 2) break; // We only want 2 extras
        
        $random_img = $all_images[$key];
        
        // Don't add the same image as main
        if ($random_img != $main_img) {
            $db->exeNoneQuery("INSERT INTO book_images (book_id, img_path) VALUES (:book_id, :img_path)", 
                array(":book_id" => $book_id, ":img_path" => $random_img));
            $total_added++;
            $added_count++;
        }
    }
}

echo "Successfully populated 'book_images' with Main Image + 2 Random Different Images per book.<br>";
echo "Total records: $total_added";
?>
