<?php
include "config/config.php";
include ROOT."/include/function.php";
spl_autoload_register("loadClass");
$db = new Db();

echo "Tables:<br>";
$tables = $db->exeQuery("SHOW TABLES");
foreach($tables as $t) {
    echo $t[0] . "<br>";
}

echo "<br>Columns in 'order':<br>";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `order`");
    print_r($rows);
} catch (Exception $e) { echo $e->getMessage(); }

echo "<br>Columns in 'orders':<br>"; // Try plural
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `orders`");
    print_r($rows);
} catch (Exception $e) { echo $e->getMessage(); }


echo "<br>Columns in 'order_detail':<br>";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `order_detail`");
    print_r($rows);
} catch (Exception $e) { echo $e->getMessage(); }

echo "<br>Columns in 'user':<br>";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `user`");
    print_r($rows);
} catch (Exception $e) { echo $e->getMessage(); }

echo "<br>Columns in 'users':<br>";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `users`");
    print_r($rows);
} catch (Exception $e) { echo $e->getMessage(); }

?>
