<?php
include "config/config.php";
include ROOT . "/include/function.php";
spl_autoload_register("loadClass");
$db = new Db();

echo "Columns in 'book':\n";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `book`");
    print_r($rows);
} catch (Exception $e) {
    echo $e->getMessage();
}

echo "\nColumns in 'category':\n";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `category`");
    print_r($rows);
} catch (Exception $e) {
    echo $e->getMessage();
}

echo "\nColumns in 'publisher':\n";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `publisher`");
    print_r($rows);
} catch (Exception $e) {
    echo $e->getMessage();
}
