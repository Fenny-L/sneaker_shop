<?php
$ac = getIndex("ac", "list");
$cats = $db->exeQuery("SELECT * FROM category");
$pubs = $db->exeQuery("SELECT * FROM publisher");

if ($ac == "list") {
    $search_name = getIndex("search_name");
    $search_cat = getIndex("search_cat");
    $search_pub = getIndex("search_pub");

    $sql = "SELECT b.*, c.cat_name, p.pub_name 
            FROM book b 
            JOIN category c ON b.cat_id = c.cat_id 
            JOIN publisher p ON b.pub_id = p.pub_id 
            WHERE 1=1 ";

    if ($search_name) $sql .= " AND b.book_name LIKE '%$search_name%' ";
    if ($search_cat) $sql .= " AND b.cat_id = '$search_cat' ";
    if ($search_pub) $sql .= " AND b.pub_id = '$search_pub' ";

    $books = $db->exeQuery($sql);
    include __DIR__ . "/list.php";
}

if ($ac == "add") {
    $task = "Add";
    include __DIR__ . "/form.php";
}

if ($ac == "do_add") {
    $book_id = postIndex("book_id");
    $book_name = postIndex("book_name");
    $price = postIndex("price");
    $description = postIndex("description");
    $cat_id = postIndex("cat_id");
    $pub_id = postIndex("pub_id");

    // Validation
    $err = "";
    if ($book_id == "") $err .= "Book ID is required. ";
    if ($book_name == "") $err .= "Book Name is required. ";

    // Check ID exist
    $chk = $db->exeQuery("SELECT book_id FROM book WHERE book_id='$book_id'");
    if (count($chk) > 0) $err .= "Book ID already exists. ";

    // Handle Image
    $img = "";
    if (isset($_FILES["img"]) && $_FILES["img"]["name"] != "") {
        $target_dir = "../image/book/"; // Relative to admins/index.php
        $target_file = $target_dir . basename($_FILES["img"]["name"]);
        if (move_uploaded_file($_FILES["img"]["tmp_name"], $target_file)) {
            $img = $_FILES["img"]["name"];
        } else {
            $err .= "Failed to upload image. ";
        }
    } else {
        $err .= "Image is required. ";
    }

    if ($err != "") {
        echo "<script>alert('Error: $err'); window.history.back();</script>";
    } else {
        $sql = "INSERT INTO book (book_id, book_name, description, price, img, pub_id, cat_id) 
                VALUES ('$book_id', '$book_name', '$description', '$price', '$img', '$pub_id', '$cat_id')";
        $db->exeQuery($sql);
        echo "<script>alert('Added successfully!'); window.location='index.php?mod=book';</script>";
    }
}

if ($ac == "edit") {
    $book_id = getIndex("id");
    $sql = "SELECT * FROM book WHERE book_id='$book_id'";
    $rows = $db->exeQuery($sql);
    if (count($rows) > 0) {
        $row = $rows[0];
        $task = "Edit";
        include __DIR__ . "/form.php";
    } else {
        echo "Book not found.";
    }
}

if ($ac == "do_edit") {
    $book_id = postIndex("book_id");
    $book_name = postIndex("book_name");
    $price = postIndex("price");
    $description = postIndex("description");
    $cat_id = postIndex("cat_id");
    $pub_id = postIndex("pub_id");

    $err = "";
    if ($book_name == "") $err .= "Book Name is required. ";

    // Image logic
    $img_update = "";
    if (isset($_FILES["img"]) && $_FILES["img"]["name"] != "") {
        $target_dir = "../image/book/";
        $target_file = $target_dir . basename($_FILES["img"]["name"]);
        if (move_uploaded_file($_FILES["img"]["tmp_name"], $target_file)) {
            $img = $_FILES["img"]["name"];
            $img_update = ", img='$img'";
        }
    }

    if ($err != "") {
        echo "<script>alert('Error: $err'); window.history.back();</script>";
    } else {
        $sql = "UPDATE book SET 
                book_name='$book_name', 
                description='$description', 
                price='$price', 
                cat_id='$cat_id', 
                pub_id='$pub_id' 
                $img_update 
                WHERE book_id='$book_id'";
        $db->exeQuery($sql); // Db class executes generic query
        echo "<script>alert('Updated successfully!'); window.location='index.php?mod=book';</script>";
    }
}

if ($ac == "delete") {
    $book_id = getIndex("id");
    $sql = "DELETE FROM book WHERE book_id='$book_id'";
    $db->exeQuery($sql);
    echo "<script>alert('Deleted successfully!'); window.location='index.php?mod=book';</script>";
}
