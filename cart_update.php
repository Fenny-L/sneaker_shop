<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('cart.php');
}

require_login();
verify_csrf();

$pdo = db();
$user = auth_user();
$userId = (int) $user['user_id'];

$cartItemId = (int) ($_POST['cart_item_id'] ?? 0);
$quantity = (int) ($_POST['quantity'] ?? 1);

if ($cartItemId <= 0) {
    redirect('cart.php');
}

$stmt = $pdo->prepare(
    'SELECT ci.cart_item_id, ci.variant_id, v.stock
     FROM cart_items ci
     JOIN product_variants v ON v.variant_id = ci.variant_id
     WHERE ci.cart_item_id = ? AND ci.user_id = ?'
);
$stmt->execute([$cartItemId, $userId]);
$item = $stmt->fetch();

if (!$item) {
    flash('error', 'Sản phẩm không có trong giỏ hàng.');
    redirect('cart.php');
}

if ($quantity <= 0) {
    $delete = $pdo->prepare('DELETE FROM cart_items WHERE cart_item_id = ? AND user_id = ?');
    $delete->execute([$cartItemId, $userId]);
    redirect('cart.php');
}

$stock = (int) $item['stock'];

if ($stock <= 0) {
    flash('error', 'Phân loại này đã hết hàng. Vui lòng xóa khỏi giỏ hoặc chọn phân loại khác.');
    redirect('cart.php');
}

$requested = min($quantity, 99);
$newQuantity = min($requested, $stock);

$update = $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE cart_item_id = ? AND user_id = ?');
$update->execute([$newQuantity, $cartItemId, $userId]);

if ($requested > $stock) {
    flash('info', 'Chỉ còn ' . $stock . ' đôi cho phân loại này. Số lượng đã được cập nhật.');
}

redirect('cart.php');
