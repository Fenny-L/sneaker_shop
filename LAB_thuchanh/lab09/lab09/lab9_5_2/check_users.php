<?php
include "config/config.php";
include ROOT . "/include/function.php";
spl_autoload_register("loadClass");
$db = new Db();

echo "Users sample:<br>";
try {
    $rows = $db->exeQuery("SELECT * FROM `user` LIMIT 5");
    print_r($rows);
} catch (Exception $e) {
    echo $e->getMessage();
}
