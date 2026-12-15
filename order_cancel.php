<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('orders.php');
}

require_login();
verify_csrf();

$pdo = db();
$user = auth_user();
$userId = (int) $user['user_id'];
$orderId = (int) ($_POST['order_id'] ?? 0);
$next = safe_next($_POST['next'] ?? '') ?: 'order_detail.php?id=' . $orderId;

$stmt = $pdo->prepare('SELECT order_id, status FROM orders WHERE order_id = ? AND user_id = ?');
$stmt->execute([$orderId, $userId]);
$order = $stmt->fetch();

if (!$order) {
    flash('error', 'Không tìm thấy đơn hàng.');
    redirect('orders.php');
}

if (!order_can_be_cancelled((string) $order['status'])) {
    flash('error', 'Đơn hàng đang ' . mb_strtolower(status_label($order['status'])) . ', không thể hủy.');
    redirect('order_detail.php?id=' . $orderId);
}

try {
    $pdo->beginTransaction();

    $lock = $pdo->prepare('SELECT status FROM orders WHERE order_id = ? AND user_id = ? FOR UPDATE');
    $lock->execute([$orderId, $userId]);
    $status = (string) $lock->fetchColumn();

    if (!order_can_be_cancelled($status)) {
        throw new DomainException('Đơn hàng vừa được cập nhật, không thể hủy nữa.');
    }

    $historyCountBefore = order_history_count($pdo, $orderId);

    $update = $pdo->prepare('UPDATE orders SET status = "cancelled" WHERE order_id = ?');
    $update->execute([$orderId]);

    record_order_history(
        $pdo,
        $orderId,
        'cancelled',
        'Chuyển trạng thái: ' . $status . ' -> cancelled',
        null,
        $historyCountBefore
    );

    restore_order_stock($pdo, $orderId);
    append_latest_history_note($pdo, $orderId, 'Khách hàng hủy đơn');

    $pdo->commit();

    flash('success', 'Đã hủy đơn hàng ' . order_code($orderId) . '.');
} catch (DomainException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', $e->getMessage());
    redirect('order_detail.php?id=' . $orderId);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'Không thể hủy đơn hàng lúc này. Vui lòng thử lại.');
    redirect('order_detail.php?id=' . $orderId);
}

redirect($next);
