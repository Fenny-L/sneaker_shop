<?php
include "config/config.php";
include ROOT . "/include/function.php";
spl_autoload_register("loadClass");
$db = new Db();

echo "Columns in 'order':\n";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `order`");
    foreach ($rows as $r) echo $r['Field'] . "\n";
} catch (Exception $e) {
    echo $e->getMessage();
}

echo "\nColumns in 'order_detail':\n";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `order_detail`");
    foreach ($rows as $r) echo $r['Field'] . "\n";
} catch (Exception $e) {
    echo $e->getMessage();
}
