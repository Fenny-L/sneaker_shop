<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('cart.php');
}

require_login();
verify_csrf();

$user = auth_user();
$cartItemId = (int) ($_POST['cart_item_id'] ?? 0);

if ($cartItemId > 0) {
    $delete = db()->prepare('DELETE FROM cart_items WHERE cart_item_id = ? AND user_id = ?');
    $delete->execute([$cartItemId, (int) $user['user_id']]);

    if ($delete->rowCount() > 0) {
        flash('info', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }
}

redirect('cart.php');
