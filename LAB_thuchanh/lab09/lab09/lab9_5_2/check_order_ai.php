<?php
include "config/config.php";
include ROOT . "/include/function.php";
spl_autoload_register("loadClass");
$db = new Db();

echo "Columns in 'order':\n";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `order`");
    print_r($rows);
} catch (Exception $e) {
    echo $e->getMessage();
}
