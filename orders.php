<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

require_login();

$pdo = db();
$user = auth_user();
$userId = (int) $user['user_id'];

$statuses = ['pending', 'confirmed', 'shipping', 'delivered', 'cancelled'];
$filter = (string) ($_GET['status'] ?? 'all');
if ($filter !== 'all' && !in_array($filter, $statuses, true)) {
    $filter = 'all';
}

$where = 'o.user_id = ?';
$params = [$userId];
if ($filter !== 'all') {
    $where .= ' AND o.status = ?';
    $params[] = $filter;
}

$stmt = $pdo->prepare(
    "SELECT o.order_id, o.status, o.payment_method, o.total_amount, o.created_at,
            COUNT(oi.order_item_id) AS line_count,
            COALESCE(SUM(oi.quantity), 0) AS total_qty
     FROM orders o
     LEFT JOIN order_items oi ON oi.order_id = o.order_id
     WHERE {$where}
     GROUP BY o.order_id
     ORDER BY o.created_at DESC, o.order_id DESC"
);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$countStmt = $pdo->prepare('SELECT status, COUNT(*) AS total FROM orders WHERE user_id = ? GROUP BY status');
$countStmt->execute([$userId]);
$counts = ['all' => 0];
foreach ($statuses as $s) {
    $counts[$s] = 0;
}
foreach ($countStmt->fetchAll() as $row) {
    $counts[$row['status']] = (int) $row['total'];
    $counts['all'] += (int) $row['total'];
}

$thumbs = [];
$firstItems = [];
if ($orders) {
    $ids = array_map(static fn (array $o): int => (int) $o['order_id'], $orders);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $itemStmt = $pdo->prepare(
        "SELECT oi.order_id, p.product_name, p.image_url, v.color, v.size, oi.quantity
         FROM order_items oi
         JOIN product_variants v ON v.variant_id = oi.variant_id
         JOIN products p ON p.product_id = v.product_id
         WHERE oi.order_id IN ({$placeholders})
         ORDER BY oi.order_item_id ASC"
    );
    $itemStmt->execute($ids);
    foreach ($itemStmt->fetchAll() as $row) {
        $oid = (int) $row['order_id'];
        if (!isset($firstItems[$oid])) {
            $firstItems[$oid] = $row;
        }
        if (count($thumbs[$oid] ?? []) < 3) {
            $thumbs[$oid][] = $row;
        }
    }
}

$pageTitle = 'Đơn hàng của tôi';
$active = 'orders';

require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-head">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Trang chủ</a>
            <span class="sep" aria-hidden="true">/</span>
            <span class="current">Đơn hàng</span>
        </nav>
        <h1>Đơn hàng của tôi</h1>
        <p>Theo dõi tiến trình giao hàng và xem lại lịch sử mua sắm của bạn.</p>
    </div>

    <div class="orders-wrap">
        <div class="chips" style="margin-bottom:22px">
            <a class="chip<?= $filter === 'all' ? ' is-active' : '' ?>" href="<?= url('orders.php') ?>">
                Tất cả <span style="opacity:.6">(<?= $counts['all'] ?>)</span>
            </a>
            <?php foreach ($statuses as $status): ?>
                <a class="chip<?= $filter === $status ? ' is-active' : '' ?>"
                   href="<?= url('orders.php?status=' . $status) ?>">
                    <?= e(status_label($status)) ?> <span style="opacity:.6">(<?= $counts[$status] ?>)</span>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (!$orders): ?>
            <div class="empty-state">
                <span class="empty-icon" aria-hidden="true">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </span>
                <h2><?= $filter === 'all' ? 'Bạn chưa có đơn hàng nào' : 'Không có đơn hàng ở trạng thái này' ?></h2>
                <p><?= $filter === 'all' ? 'Khi đặt hàng, đơn của bạn sẽ xuất hiện tại đây để theo dõi.' : 'Thử chọn trạng thái khác hoặc xem tất cả đơn hàng.' ?></p>
                <?php if ($filter === 'all'): ?>
                    <a class="btn btn-primary" href="<?= url('products.php') ?>">Bắt đầu mua sắm</a>
                <?php else: ?>
                    <a class="btn btn-primary" href="<?= url('orders.php') ?>">Xem tất cả đơn hàng</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <?php
                    $oid = (int) $order['order_id'];
                    $orderThumbs = $thumbs[$oid] ?? [];
                    $first = $firstItems[$oid] ?? null;
                    $lineCount = (int) $order['line_count'];
                    $canCancel = order_can_be_cancelled((string) $order['status']);
                    ?>
                    <article class="order-card">
                        <div class="order-card-head">
                            <div>
                                <a class="order-id" href="<?= url('order_detail.php?id=' . $oid) ?>"><?= order_code($oid) ?></a>
                                <span class="order-date"><?= date_vn($order['created_at']) ?></span>
                            </div>
                            <span class="badge badge-<?= e($order['status']) ?>"><?= e(status_label($order['status'])) ?></span>
                        </div>

                        <div class="order-card-body">
                            <div class="order-thumbs">
                                <?php foreach ($orderThumbs as $thumb): ?>
                                    <img src="<?= e(product_image($thumb['image_url'])) ?>" alt="">
                                <?php endforeach; ?>
                                <?php if ($lineCount > 3): ?>
                                    <span class="more">+<?= $lineCount - 3 ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="order-summary-text">
                                <strong><?= e($first['product_name'] ?? 'Đơn hàng') ?></strong>
                                <?php if ($first): ?>
                                    <?= e($first['color']) ?> · Size <?= (int) $first['size'] ?>
                                <?php endif; ?>
                                <?php if ($lineCount > 1): ?>
                                    và <?= $lineCount - 1 ?> sản phẩm khác
                                <?php endif; ?>
                            </div>

                            <div class="order-total">
                                <small><?= (int) $order['total_qty'] ?> sản phẩm</small>
                                <strong><?= money($order['total_amount']) ?></strong>
                            </div>
                        </div>

                        <div class="order-card-foot">
                            <span class="order-pay">
                                <?= $order['payment_method'] === 'cod' ? 'Thanh toán khi nhận hàng' : 'Chuyển khoản ngân hàng' ?>
                            </span>
                            <div class="order-actions">
                                <?php if ($canCancel): ?>
                                    <form class="inline-form" method="post" action="<?= url('order_cancel.php') ?>"
                                          data-confirm="Bạn chắc chắn muốn hủy đơn hàng <?= order_code($oid) ?>?" data-confirm-tone="danger">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="order_id" value="<?= $oid ?>">
                                        <button type="submit" class="btn btn-danger-outline btn-sm">Hủy đơn</button>
                                    </form>
                                <?php endif; ?>
                                <a class="btn btn-outline btn-sm" href="<?= url('order_detail.php?id=' . $oid) ?>">
                                    Xem chi tiết
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
