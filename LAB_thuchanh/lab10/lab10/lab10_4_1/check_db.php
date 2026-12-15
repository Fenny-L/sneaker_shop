<?php
include "config/config.php";
include ROOT . "/classes/Db.class.php";
$db = new Db();
echo "<h3>Users Table Columns:</h3>";
$data = $db->exeQuery("SHOW COLUMNS FROM users");
echo "<pre>";
print_r($data);
echo "</pre>";
