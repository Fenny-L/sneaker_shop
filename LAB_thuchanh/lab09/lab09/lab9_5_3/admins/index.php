<?php
include "../config/config.php";
include ROOT . "/include/function.php";
if (!isset($_SESSION)) session_start();
spl_autoload_register("loadClass");
$db = new Db();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Admin Panel</title>
    <style>
        body {
            font-family: sans-serif;
        }

        .menu {
            background: #eee;
            padding: 10px;
            margin-bottom: 20px;
        }

        .menu a {
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
            color: #333;
        }

        .container {
            width: 90%;
            margin: 0 auto;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: inline-block;
            width: 120px;
            font-weight: bold;
        }

        input[type="text"],
        select,
        textarea {
            width: 300px;
            padding: 5px;
        }

        .msg {
            color: green;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .err {
            color: red;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="menu">
        <a href="index.php">Dashboard</a>
        <a href="index.php?mod=book">Book Management</a>
        <a href="../index.php">View Site</a>
    </div>
    <div class="container">
        <?php
        $mod = getIndex("mod", "dashboard");
        if ($mod == "dashboard") {
            echo "<h1>Welcome to Admin Panel</h1>";
        }
        if ($mod == "book") {
            include "module/book/index.php";
        }
        ?>
    </div>
</body>

</html>