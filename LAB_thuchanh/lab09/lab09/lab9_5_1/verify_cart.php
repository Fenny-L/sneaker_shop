<?php
session_start();
include "config/config.php";
include ROOT . "/include/function.php";
spl_autoload_register("loadClass");

// Mock Db class if needed, but we can use real one if DB is accessible.
// Assuming DB is accessible as per previous steps.

$cart = new Cart();

// Clear cart for testing
$_SESSION['cart'] = array();
$cart = new Cart(); // Re-init to pick up empty cart

// Add an item (assuming book_id 'B01' exists, based on typical sample data, or I can query one first)
$db = new Db();
$book = $db->exeQuery("SELECT book_id FROM book LIMIT 1");
if (empty($book)) {
    echo "No books in DB to test.";
    exit;
}
$book_id = $book[0]['book_id'];

echo "Adding book $book_id to cart...<br>";
// Manually add to session to avoid redirect in add() method or suppress output
// Actually add() method echoes script redirect. We can just manipulate $_SESSION directly for testing show()
$_SESSION['cart'][$book_id] = 2;
$cart = new Cart(); // Re-init

echo "Calling show()...<br>";
ob_start();
$cart->show();
$output = ob_get_clean();

echo "Output length: " . strlen($output) . "<br>";
if (strpos($output, "<table") !== false && strpos($output, "Image") !== false && strpos($output, "Total") !== false) {
    echo "Verification PASSED: Table structure found.<br>";
} else {
    echo "Verification FAILED: Table structure not found.<br>";
}

if (strpos($output, "value='2'") !== false) {
    echo "Verification PASSED: Quantity 2 found.<br>";
} else {
    echo "Verification FAILED: Quantity 2 not found.<br>";
}

echo "<hr>Generated HTML:<br>";
echo htmlspecialchars($output);
