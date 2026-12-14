<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/products.php');
}

verify_csrf();

$pdo = db();
$productId = (int) ($_POST['product_id'] ?? 0);
$next = safe_next($_POST['next'] ?? '') ?: 'admin/products.php';

if ($productId <= 0) {
    flash('error', 'Sản phẩm không hợp lệ.');
    redirect($next);
}

$stmt = $pdo->prepare('SELECT product_name, is_active FROM products WHERE product_id = ?');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    flash('error', 'Không tìm thấy sản phẩm.');
    redirect($next);
}

$newState = (int) $product['is_active'] === 1 ? 0 : 1;
$update = $pdo->prepare('UPDATE products SET is_active = ? WHERE product_id = ?');
$update->execute([$newState, $productId]);

flash('success', $newState === 1
    ? 'Đã hiển thị sản phẩm “' . $product['product_name'] . '” trên cửa hàng.'
    : 'Đã ẩn sản phẩm “' . $product['product_name'] . '” khỏi cửa hàng.');

redirect($next);
