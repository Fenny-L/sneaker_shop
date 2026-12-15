<?php
include "config/config.php";
include ROOT . "/include/function.php";
spl_autoload_register("loadClass");
$db = new Db();

echo "All Tables:\n";
$tables = $db->exeQuery("SHOW TABLES");
foreach ($tables as $t) {
    echo $t[0] . "\n";
}

echo "\nColumns in 'admins':\n";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `admins`");
    foreach ($rows as $r) echo $r['Field'] . "\n";
} catch (Exception $e) {
    echo $e->getMessage();
}
