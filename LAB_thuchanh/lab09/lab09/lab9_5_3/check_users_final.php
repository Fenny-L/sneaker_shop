<?php
include "config/config.php";
include ROOT . "/include/function.php";
spl_autoload_register("loadClass");
$db = new Db();

echo "Columns in 'users':\n";
try {
    $rows = $db->exeQuery("SHOW COLUMNS FROM `users`");
    foreach ($rows as $r) echo $r['Field'] . "\n";
} catch (Exception $e) {
    echo $e->getMessage();
}

echo "\nSample Users:\n";
try {
    $rows = $db->exeQuery("SELECT * FROM `users` LIMIT 5");
    print_r($rows);
} catch (Exception $e) {
    echo $e->getMessage();
}
