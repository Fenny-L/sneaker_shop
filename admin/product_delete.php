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

$stmt = $pdo->prepare('SELECT product_name FROM products WHERE product_id = ?');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    flash('error', 'Không tìm thấy sản phẩm.');
    redirect($next);
}

$refStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM order_items oi
     JOIN product_variants v ON v.variant_id = oi.variant_id
     WHERE v.product_id = ?'
);
$refStmt->execute([$productId]);
$references = (int) $refStmt->fetchColumn();

if ($references > 0) {
    flash('error', 'Sản phẩm “' . $product['product_name'] . '” đã xuất hiện trong ' . $references
        . ' dòng đơn hàng nên không thể xóa. Hãy dùng nút “Ẩn” để ngừng bán.');
    redirect($next);
}

try {
    $pdo->beginTransaction();
    $deleteVariants = $pdo->prepare('DELETE FROM product_variants WHERE product_id = ?');
    $deleteVariants->execute([$productId]);
    $deleteProduct = $pdo->prepare('DELETE FROM products WHERE product_id = ?');
    $deleteProduct->execute([$productId]);
    $pdo->commit();

    flash('success', 'Đã xóa sản phẩm “' . $product['product_name'] . '”.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'Không thể xóa sản phẩm lúc này. Vui lòng thử lại.');
}

redirect($next);
