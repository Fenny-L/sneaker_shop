<?php
$ac = getIndex("ac", "login");

if ($ac == "login") {
    include "module/user/login.php";
}

if ($ac == "dologin") {
    $email = postIndex("email");
    $password = md5(postIndex("password"));

    // Check login
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password' ";
    $users = $db->exeQuery($sql);

    if (count($users) > 0) {
        // Login success
        $_SESSION["user_id"] = $users[0]["email"]; // Using email as user_id based on previous observation, or I should check if there is an ID?
        // Let's check columns again. Columns in 'users': email, password, name, address, phone. 
        // There is no auto-increment ID column shown in previous output. 
        // Wait, let me check check_users_final.php output again.
        // Columns: email, password, name, address, phone.
        // Primary key seems to be email? checking check_db.php output...
        // [0] => Array ( [Field] => email [Type] => varchar(50) [Null] => NO [Key] => PRI ... )
        // Yes, email is PK.

        $_SESSION["user_login"] = $users[0];

        echo "<script language='javascript'>
            alert('Login successful!');
            window.location='index.php?mod=cart'; 
        </script>";
    } else {
        echo "<script language='javascript'>
            alert('Login failed! Please check your email and password.');
            window.location='index.php?mod=user&ac=login';
        </script>";
    }
}

if ($ac == "logout") {
    unset($_SESSION["user_login"]);
    echo "<script language='javascript'>
            window.location='index.php'; 
        </script>";
}
