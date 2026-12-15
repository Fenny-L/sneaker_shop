<?php
include "config/config.php";
include ROOT."/include/function.php";
spl_autoload_register("loadClass");
$db = new Db();
$sql = "SHOW COLUMNS FROM book";
$rows = $db->exeQuery($sql);
echo "<pre>";
print_r($rows);
echo "</pre>";
?>
