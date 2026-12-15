<?php
if (!defined("ROOT")) exit("Err!");
$ac = getIndex("ac", "form");
if ($ac == "form") {
    include ROOT . "/module/search/form.php";
}
if ($ac == "result") {
    include ROOT . "/module/search/result.php";
}
