<?php
include "config/config.php";
include ROOT . "/include/function.php";
spl_autoload_register("loadClass");
$db = new Db();

echo "All Tables:\n";
$tables = $db->exeQuery("SHOW TABLES");
print_r($tables);

echo "\nColumns in 'admin':\n";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `admin`");
    foreach ($rows as $r) echo $r['Field'] . "\n";
} catch (Exception $e) {
    echo $e->getMessage();
}
