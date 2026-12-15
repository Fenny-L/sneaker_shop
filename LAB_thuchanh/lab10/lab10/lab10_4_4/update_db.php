<?php
include "config/config.php";
include ROOT . "/classes/Db.class.php";
$db = new Db();

// Check if column exists first to avoid error
$columns = $db->exeQuery("SHOW COLUMNS FROM users LIKE 'pass_reset'");
if (count($columns) == 0) {
    $sql = "ALTER TABLE users ADD pass_reset VARCHAR(50) DEFAULT NULL";
    $db->exeNoneQuery($sql);
    echo "Added pass_reset column successfully.";
} else {
    echo "Column pass_reset already exists.";
}
