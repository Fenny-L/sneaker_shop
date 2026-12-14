<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

require_login();

$pdo = db();
$user = auth_user();
$userId = (int) $user['user_id'];
$orderId = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM orders WHERE order_id = ? AND user_id = ?');
$stmt->execute([$orderId, $userId]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    $pageTitle = 'Không tìm thấy đơn hàng';
    $active = 'orders';
    require __DIR__ . '/includes/header.php';
    ?>
    <div class="container">
        <div class="empty-state">
            <span class="empty-icon" aria-hidden="true">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
            </span>
            <h2>Không tìm thấy đơn hàng</h2>
            <p>Đơn hàng không tồn tại hoặc không thuộc tài khoản của bạn.</p>
            <a class="btn btn-primary" href="<?= url('orders.php') ?>">Xem đơn hàng của tôi</a>
        </div>
    </div>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$itemStmt = $pdo->prepare(
    'SELECT oi.order_item_id, oi.quantity, oi.unit_price,
            v.color, v.size,
            p.product_id, p.product_name, p.image_url
     FROM order_items oi
     JOIN product_variants v ON v.variant_id = oi.variant_id
     JOIN products p ON p.product_id = v.product_id
     WHERE oi.order_id = ?
     ORDER BY oi.order_item_id ASC'
);
$itemStmt->execute([$orderId]);
$items = $itemStmt->fetchAll();

$historyStmt = $pdo->prepare(
    'SELECT h.history_id, h.status, h.note, h.changed_at, u.full_name AS changed_by_name
     FROM order_status_history h
     LEFT JOIN users u ON u.user_id = h.changed_by
     WHERE h.order_id = ?
     ORDER BY h.changed_at DESC, h.history_id DESC'
);
$historyStmt->execute([$orderId]);
$history = $historyStmt->fetchAll();

$historyByStatus = [];
foreach (array_reverse($history) as $entry) {
    if (!isset($historyByStatus[$entry['status']])) {
        $historyByStatus[$entry['status']] = $entry;
    }
}

$flow = ['pending', 'confirmed', 'shipping', 'delivered'];
$cancelled = $order['status'] === 'cancelled';
$currentIndex = array_search($order['status'], $flow, true);
if ($currentIndex === false) {
    $currentIndex = 0;
}
$canCancel = order_can_be_cancelled((string) $order['status']);

$itemCount = 0;
foreach ($items as $item) {
    $itemCount += (int) $item['quantity'];
}

$pageTitle = 'Đơn hàng ' . order_code($orderId);
$active = 'orders';

require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-head">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Trang chủ</a>
            <span class="sep" aria-hidden="true">/</span>
            <a href="<?= url('orders.php') ?>">Đơn hàng</a>
            <span class="sep" aria-hidden="true">/</span>
            <span class="current"><?= order_code($orderId) ?></span>
        </nav>

        <div class="order-head-card">
            <div>
                <h1>Đơn hàng <?= order_code($orderId) ?></h1>
                <div class="meta">Đặt lúc <?= date_vn($order['created_at']) ?> · <?= $itemCount ?> sản phẩm</div>
            </div>
            <span class="badge badge-<?= e($order['status']) ?>"><?= e(status_label($order['status'])) ?></span>
        </div>
    </div>

    <div class="order-detail-grid">
        <div>
            <?php if ($cancelled): ?>
                <div class="cancel-banner">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                    <div>
                        <strong>Đơn hàng đã được hủy</strong>
                        <p style="margin-top:2px">Đơn hàng này không còn hiệu lực. Nếu bạn cần hỗ trợ thêm, hãy liên hệ hotline <?= e(SHOP_PHONE) ?>.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="track">
                    <h2>Trạng thái đơn hàng</h2>
                    <div class="track-steps">
                        <?php foreach ($flow as $i => $status): ?>
                            <?php
                            $stepClass = '';
                            if ($i < $currentIndex) {
                                $stepClass = ' is-done';
                            } elseif ($i === $currentIndex) {
                                $stepClass = ' is-current';
                            }
                            $entry = $historyByStatus[$status] ?? null;
                            ?>
                            <div class="step<?= $stepClass ?>">
                                <strong><?= e(status_label($status)) ?></strong>
                                <time><?= $entry ? date_vn($entry['changed_at']) : 'Đang chờ' ?></time>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Sản phẩm</h2>
                        <p><?= $itemCount ?> đôi giày trong đơn hàng này.</p>
                    </div>
                </div>

                <div class="item-list">
                    <?php foreach ($items as $item): ?>
                        <div class="item-row">
                            <img src="<?= e(product_image($item['image_url'])) ?>" alt="<?= e($item['product_name']) ?>">
                            <div class="item-row-info">
                                <a href="<?= url('product.php?id=' . (int) $item['product_id']) ?>"><?= e($item['product_name']) ?></a>
                                <span>Màu <?= e($item['color']) ?> · Size <?= (int) $item['size'] ?></span>
                                <span><?= money($item['unit_price']) ?> × <?= (int) $item['quantity'] ?></span>
                            </div>
                            <div class="item-row-qty">×<?= (int) $item['quantity'] ?></div>
                            <div class="item-row-price"><?= money((int) $item['unit_price'] * (int) $item['quantity']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Lịch sử cập nhật</h2>
                        <p>Mọi thay đổi trạng thái đều được ghi lại.</p>
                    </div>
                </div>

                <div class="history" style="margin-top:0;padding-top:0;border-top:0">
                    <?php foreach ($history as $entry): ?>
                        <div class="history-item">
                            <span class="history-dot" aria-hidden="true"></span>
                            <div class="history-body">
                                <strong><?= e(status_label($entry['status'])) ?></strong>
                                <span><?= date_vn($entry['changed_at']) ?><?= $entry['changed_by_name'] ? ' · ' . e($entry['changed_by_name']) : '' ?></span>
                                <?php if (!empty($entry['note'])): ?>
                                    <span><?= e(pretty_history_note($entry['note'])) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <aside>
            <div class="summary">
                <h2>Thông tin giao hàng</h2>

                <div class="info-block">
                    <span>Người nhận</span>
                    <p><strong><?= e($order['receiver_name']) ?></strong><br><?= e($order['receiver_phone']) ?></p>
                </div>
                <div class="info-block">
                    <span>Địa chỉ</span>
                    <p><?= e($order['shipping_address']) ?></p>
                </div>
                <?php if (!empty($order['note'])): ?>
                    <div class="info-block">
                        <span>Ghi chú</span>
                        <p><?= e($order['note']) ?></p>
                    </div>
                <?php endif; ?>

                <div class="info-row" style="margin-top:8px">
                    <span>Thanh toán</span>
                    <strong><?= e(payment_label($order['payment_method'])) ?></strong>
                </div>

                <div class="summary-row" style="margin-top:14px">
                    <span>Tạm tính (<?= $itemCount ?> sản phẩm)</span>
                    <strong><?= money($order['total_amount']) ?></strong>
                </div>
                <div class="summary-row">
                    <span>Phí vận chuyển</span>
                    <span class="free">Miễn phí</span>
                </div>
                <div class="summary-total">
                    <span>Tổng cộng</span>
                    <strong><?= money($order['total_amount']) ?></strong>
                </div>

                <?php if ($order['payment_method'] === 'bank_transfer' && !$cancelled): ?>
                    <div class="bank-box">
                        <strong>Thông tin chuyển khoản</strong>
                        Ngân hàng: <b><?= e(BANK_NAME) ?></b><br>
                        Số tài khoản: <b><?= e(BANK_ACCOUNT_NUMBER) ?></b><br>
                        Chủ tài khoản: <b><?= e(BANK_ACCOUNT_NAME) ?></b><br>
                        Nội dung: <b>Thanh toan <?= order_code($orderId) ?></b>
                    </div>
                <?php endif; ?>

                <?php if ($canCancel): ?>
                    <form method="post" action="<?= url('order_cancel.php') ?>" style="margin-top:16px"
                          data-confirm="Bạn chắc chắn muốn hủy đơn hàng <?= order_code($orderId) ?>?" data-confirm-tone="danger">
                        <?= csrf_field() ?>
                        <input type="hidden" name="order_id" value="<?= $orderId ?>">
                        <input type="hidden" name="next" value="<?= e('order_detail.php?id=' . $orderId) ?>">
                        <button class="btn btn-danger-outline btn-block" type="submit">Hủy đơn hàng</button>
                    </form>
                <?php endif; ?>

                <p class="summary-note" style="text-align:center">
                    Cần hỗ trợ? Gọi <a href="tel:<?= e(preg_replace('/\s+/', '', SHOP_PHONE)) ?>"><?= e(SHOP_PHONE) ?></a>
                </p>
            </div>
        </aside>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
