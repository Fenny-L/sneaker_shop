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

$variantId = (int) ($_POST['variant_id'] ?? 0);
$quantity = (int) ($_POST['quantity'] ?? 1);
$quantity = max(1, min(99, $quantity));
$next = safe_next($_POST['next'] ?? '') ?: 'cart.php';

if ($variantId <= 0) {
    flash('error', 'Vui lòng chọn màu sắc và kích thước.');
    redirect($next);
}

$stmt = $pdo->prepare(
    'SELECT v.variant_id, v.color, v.size, v.stock, p.product_name, p.is_active
     FROM product_variants v
     JOIN products p ON p.product_id = v.product_id
     WHERE v.variant_id = ?'
);
$stmt->execute([$variantId]);
$variant = $stmt->fetch();

if (!$variant || !(int) $variant['is_active']) {
    flash('error', 'Sản phẩm không còn bán hoặc không hợp lệ.');
    redirect($next);
}
if ((int) $variant['stock'] <= 0) {
    flash('error', 'Phân loại bạn chọn đã hết hàng. Vui lòng chọn màu hoặc size khác.');
    redirect($next);
}

try {
    $pdo->beginTransaction();

    $lock = $pdo->prepare('SELECT stock FROM product_variants WHERE variant_id = ? FOR UPDATE');
    $lock->execute([$variantId]);
    $stock = (int) $lock->fetchColumn();

    if ($stock <= 0) {
        $pdo->rollBack();
        flash('error', 'Phân loại bạn chọn vừa hết hàng. Vui lòng chọn phân loại khác.');
        redirect($next);
    }

    $stmt = $pdo->prepare('SELECT cart_item_id, quantity FROM cart_items WHERE user_id = ? AND variant_id = ? FOR UPDATE');
    $stmt->execute([$userId, $variantId]);
    $existing = $stmt->fetch();

    $currentQty = $existing ? (int) $existing['quantity'] : 0;
    $newQty = min($stock, $currentQty + $quantity);

    if ($existing) {
        $update = $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE cart_item_id = ?');
        $update->execute([$newQty, (int) $existing['cart_item_id']]);
    } else {
        $insert = $pdo->prepare('INSERT INTO cart_items (user_id, variant_id, quantity) VALUES (?, ?, ?)');
        $insert->execute([$userId, $variantId, $newQty]);
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'Không thể thêm vào giỏ hàng. Vui lòng thử lại.');
    redirect($next);
}

$label = $variant['product_name'] . ' · ' . $variant['color'] . ' · Size ' . (int) $variant['size'];

if ($currentQty > 0 && $newQty < $currentQty + $quantity) {
    flash('info', 'Đã thêm ' . $label . '. Giỏ hàng đã đạt số lượng tối đa còn lại (' . $newQty . ').');
} else {
    flash('success', 'Đã thêm ' . $label . ' vào giỏ hàng.');
}

redirect($next);
