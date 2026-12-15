<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pdo = db();
$orderId = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT o.*, u.full_name AS customer_name, u.email AS customer_email, u.phone AS customer_phone
     FROM orders o
     JOIN users u ON u.user_id = o.user_id
     WHERE o.order_id = ?'
);
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    $pageTitle = 'Không tìm thấy đơn hàng';
    $adminActive = 'orders';
    require __DIR__ . '/includes/header.php';
    echo '<div class="panel"><p>Đơn hàng không tồn tại. <a href="' . e(url('admin/orders.php')) . '" style="text-decoration:underline">Quay lại danh sách</a>.</p></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$errors = [];
$noteOld = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $newStatus = (string) ($_POST['status'] ?? '');
    $note = trim((string) ($_POST['note'] ?? ''));
    $noteOld = $note;
    $allowed = order_allowed_transitions((string) $order['status']);

    if (!in_array($newStatus, $allowed, true)) {
        $errors['status'] = 'Không thể chuyển sang trạng thái này.';
    }
    if (mb_strlen($note) > 255) {
        $errors['note'] = 'Ghi chú tối đa 255 ký tự.';
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            $lock = $pdo->prepare('SELECT status FROM orders WHERE order_id = ? FOR UPDATE');
            $lock->execute([$orderId]);
            $lockedStatus = (string) $lock->fetchColumn();

            if (!in_array($newStatus, order_allowed_transitions($lockedStatus), true)) {
                throw new DomainException('Trạng thái đơn hàng vừa thay đổi. Vui lòng tải lại trang.');
            }

            $historyCountBefore = order_history_count($pdo, $orderId);

            $update = $pdo->prepare('UPDATE orders SET status = ? WHERE order_id = ?');
            $update->execute([$newStatus, $orderId]);

            record_order_history(
                $pdo,
                $orderId,
                $newStatus,
                'Chuyển trạng thái: ' . $lockedStatus . ' -> ' . $newStatus,
                $adminId,
                $historyCountBefore
            );

            if ($newStatus === 'cancelled') {
                restore_order_stock($pdo, $orderId);
            }

            append_latest_history_note($pdo, $orderId, $note);

            $markAdmin = $pdo->prepare(
                'UPDATE order_status_history SET changed_by = ?
                 WHERE order_id = ?
                 ORDER BY history_id DESC
                 LIMIT 1'
            );
            $markAdmin->execute([$adminId, $orderId]);

            $pdo->commit();

            flash('success', 'Đã cập nhật đơn ' . order_code($orderId) . ' sang “' . status_label($newStatus) . '”.'
                . ($newStatus === 'cancelled' ? ' Tồn kho đã được hoàn lại.' : ''));

            redirect('admin/order_detail.php?id=' . $orderId);
        } catch (DomainException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors['status'] = $e->getMessage();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors['general'] = 'Không thể cập nhật đơn hàng. Vui lòng thử lại.';
        }
    }

    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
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

$allowedTransitions = order_allowed_transitions((string) $order['status']);
$itemCount = 0;
foreach ($items as $item) {
    $itemCount += (int) $item['quantity'];
}

$pageTitle = 'Đơn ' . order_code($orderId);
$adminActive = 'orders';

require __DIR__ . '/includes/header.php';
?>

<div class="admin-topbar">
    <div>
        <h1>Đơn hàng <?= order_code($orderId) ?></h1>
        <p class="sub">Đặt lúc <?= date_vn($order['created_at']) ?> · <?= $itemCount ?> sản phẩm · <span class="badge badge-<?= e($order['status']) ?>"><?= e(status_label($order['status'])) ?></span></p>
    </div>
    <div class="admin-topbar-actions">
        <a class="btn btn-ghost btn-sm" href="<?= url('admin/orders.php') ?>">← Danh sách đơn</a>
    </div>
</div>

<?php if (isset($errors['general'])): ?>
    <div class="alert alert-error" style="margin-bottom:18px" role="alert">
        <span class="alert-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
        </span>
        <p><?= e($errors['general']) ?></p>
    </div>
<?php endif; ?>

<?php if ($order['status'] === 'cancelled'): ?>
    <div class="cancel-banner">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
        <div><strong>Đơn hàng đã bị hủy.</strong> Tồn kho của các sản phẩm trong đơn đã được hoàn lại.</div>
    </div>
<?php endif; ?>

<div class="admin-grid">
    <div>
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Sản phẩm trong đơn</h2>
                    <p><?= count($items) ?> dòng · <?= $itemCount ?> đôi</p>
                </div>
            </div>

            <div class="item-list">
                <?php foreach ($items as $item): ?>
                    <div class="item-row">
                        <img src="<?= e(product_image($item['image_url'])) ?>" alt="<?= e($item['product_name']) ?>">
                        <div class="item-row-info">
                            <a href="<?= url('admin/product_form.php?id=' . (int) $item['product_id']) ?>"><?= e($item['product_name']) ?></a>
                            <span>Màu <?= e($item['color']) ?> · Size <?= (int) $item['size'] ?></span>
                            <span><?= money($item['unit_price']) ?> × <?= (int) $item['quantity'] ?></span>
                        </div>
                        <div class="item-row-price"><?= money((int) $item['unit_price'] * (int) $item['quantity']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="summary-row" style="margin-top:16px;border-top:1px solid var(--line);padding-top:14px">
                <span>Tạm tính</span>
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
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Lịch sử trạng thái</h2>
                    <p>Ghi nhận tự động mỗi khi trạng thái thay đổi.</p>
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

    <aside class="form-side">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Cập nhật trạng thái</h2>
                    <p>Hiện tại: <?= e(status_label($order['status'])) ?>.</p>
                </div>
            </div>

            <?php if ($allowedTransitions): ?>
                <form method="post" action="<?= url('admin/order_detail.php?id=' . $orderId) ?>" data-confirm="Cập nhật trạng thái đơn hàng?">
                    <?= csrf_field() ?>

                    <div class="field<?= isset($errors['status']) ? ' has-error' : '' ?>">
                        <label for="status">Trạng thái mới</label>
                        <select id="status" name="status" required>
                            <?php foreach ($allowedTransitions as $next): ?>
                                <option value="<?= e($next) ?>"><?= e(status_label($next)) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['status'])): ?><span class="field-error"><?= e($errors['status']) ?></span><?php endif; ?>
                    </div>

                    <div class="field" style="margin-top:12px<?= isset($errors['note']) ? ';' : '' ?>">
                        <label for="note">Ghi chú <span style="text-transform:none;letter-spacing:0;font-weight:400">(không bắt buộc)</span></label>
                        <input type="text" id="note" name="note" value="<?= e($noteOld) ?>" maxlength="255" placeholder="Ví dụ: đã gọi xác nhận với khách">
                        <?php if (isset($errors['note'])): ?><span class="field-error"><?= e($errors['note']) ?></span><?php endif; ?>
                    </div>

                    <p class="field-hint" style="margin-top:10px">Chuyển sang “Đã hủy” sẽ hoàn lại tồn kho cho các sản phẩm trong đơn.</p>

                    <button class="btn btn-primary btn-block" style="margin-top:12px" type="submit">Cập nhật đơn hàng</button>
                </form>
            <?php else: ?>
                <p style="font-size:13.5px;color:var(--muted);line-height:1.6">
                    Đơn hàng đang ở trạng thái “<?= e(status_label($order['status'])) ?>” nên không còn bước xử lý tiếp theo.
                </p>
            <?php endif; ?>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Người nhận</h2>
                </div>
            </div>

            <div class="info-list">
                <div class="info-row"><span>Họ tên</span><strong><?= e($order['receiver_name']) ?></strong></div>
                <div class="info-row"><span>Điện thoại</span><strong><?= e($order['receiver_phone']) ?></strong></div>
                <div class="info-row"><span>Tài khoản</span><strong><?= e($order['customer_email']) ?></strong></div>
                <div class="info-row"><span>Thanh toán</span><strong><?= e(payment_label($order['payment_method'])) ?></strong></div>
            </div>

            <div class="info-block">
                <span>Địa chỉ giao hàng</span>
                <p><?= e($order['shipping_address']) ?></p>
            </div>

            <?php if (!empty($order['note'])): ?>
                <div class="info-block">
                    <span>Ghi chú của khách</span>
                    <p><?= e($order['note']) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($order['payment_method'] === 'bank_transfer' && $order['status'] !== 'cancelled'): ?>
                <div class="bank-box">
                    <strong>Khách thanh toán bằng chuyển khoản</strong>
                    <?= e(BANK_NAME) ?> · STK <b><?= e(BANK_ACCOUNT_NUMBER) ?></b><br>
                    Nội dung: <b>Thanh toan <?= order_code($orderId) ?></b><br>
                    Hãy kiểm tra giao dịch trước khi chuyển sang “Đang giao”.
                </div>
            <?php endif; ?>
        </div>
    </aside>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
