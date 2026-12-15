<?php
session_start();
include "config/config.php";
include "include/function.php";
spl_autoload_register("loadClass");

// Simulate cart
$_SESSION['cart'] = array('b1' => 2, 'b2' => 1);
$cart = new Cart();
echo "Cart items before clear: " . $cart->getNumItem() . "\n";

$cart->clear();
echo "Cart items after clear: " . $cart->getNumItem() . "\n";
echo "Session cart count: " . count($_SESSION['cart']) . "\n";
