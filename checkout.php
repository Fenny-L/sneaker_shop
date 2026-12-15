<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

require_login();

$pdo = db();
$user = auth_user();
$userId = (int) $user['user_id'];

$fetchCart = static function () use ($pdo, $userId): array {
    $stmt = $pdo->prepare(
        'SELECT ci.cart_item_id, ci.variant_id, ci.quantity,
                v.color, v.size, v.stock,
                p.product_id, p.product_name, p.price, p.image_url, p.is_active
         FROM cart_items ci
         JOIN product_variants v ON v.variant_id = ci.variant_id
         JOIN products p ON p.product_id = v.product_id
         WHERE ci.user_id = ?
         ORDER BY ci.cart_item_id ASC'
    );
    $stmt->execute([$userId]);

    return $stmt->fetchAll();
};

$items = $fetchCart();

if (!$items) {
    flash('info', 'Giỏ hàng của bạn đang trống.');
    redirect('cart.php');
}

$errors = [];
$generalError = '';
$form = [
    'receiver_name'    => (string) ($_POST['receiver_name'] ?? $user['full_name']),
    'receiver_phone'   => (string) ($_POST['receiver_phone'] ?? $user['phone']),
    'shipping_address' => (string) ($_POST['shipping_address'] ?? $user['address']),
    'note'             => (string) ($_POST['note'] ?? ''),
    'payment_method'   => (string) ($_POST['payment_method'] ?? 'cod'),
];

$subtotal = 0;
$itemCount = 0;
$stockIssue = false;

foreach ($items as $item) {
    $subtotal += (int) $item['price'] * (int) $item['quantity'];
    $itemCount += (int) $item['quantity'];
    if (!(int) $item['is_active'] || (int) $item['quantity'] > (int) $item['stock']) {
        $stockIssue = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $form['receiver_name'] = trim($form['receiver_name']);
    $form['receiver_phone'] = trim($form['receiver_phone']);
    $form['shipping_address'] = trim($form['shipping_address']);
    $form['note'] = trim($form['note']);

    if (mb_strlen($form['receiver_name']) < 2 || mb_strlen($form['receiver_name']) > 100) {
        $errors['receiver_name'] = 'Vui lòng nhập họ tên người nhận (2 – 100 ký tự).';
    }

    $phoneDigits = preg_replace('/[\s.\-]/', '', $form['receiver_phone']) ?? '';
    if (!preg_match('/^0\d{9,10}$/', $phoneDigits)) {
        $errors['receiver_phone'] = 'Số điện thoại không hợp lệ (10 – 11 số, bắt đầu bằng 0).';
    }

    if (mb_strlen($form['shipping_address']) < 5 || mb_strlen($form['shipping_address']) > 255) {
        $errors['shipping_address'] = 'Vui lòng nhập địa chỉ giao hàng cụ thể (5 – 255 ký tự).';
    }

    if (mb_strlen($form['note']) > 255) {
        $errors['note'] = 'Ghi chú tối đa 255 ký tự.';
    }

    if (!in_array($form['payment_method'], ['cod', 'bank_transfer'], true)) {
        $errors['payment_method'] = 'Vui lòng chọn phương thức thanh toán.';
    }

    if ($stockIssue) {
        $generalError = 'Một số sản phẩm trong giỏ đã hết hàng hoặc vượt quá tồn kho. Vui lòng quay lại giỏ hàng để cập nhật.';
    }

    if (!$errors && $generalError === '') {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'SELECT ci.cart_item_id, ci.variant_id, ci.quantity,
                        v.color, v.size, v.stock,
                        p.product_id, p.product_name, p.price, p.is_active
                 FROM cart_items ci
                 JOIN product_variants v ON v.variant_id = ci.variant_id
                 JOIN products p ON p.product_id = v.product_id
                 WHERE ci.user_id = ?
                 FOR UPDATE'
            );
            $stmt->execute([$userId]);
            $lockedItems = $stmt->fetchAll();

            if (!$lockedItems) {
                throw new DomainException('Giỏ hàng của bạn đang trống.');
            }

            $total = 0;
            foreach ($lockedItems as $item) {
                if (!(int) $item['is_active']) {
                    throw new DomainException('Sản phẩm “' . $item['product_name'] . '” đã ngừng bán. Vui lòng xóa khỏi giỏ hàng.');
                }
                if ((int) $item['quantity'] > (int) $item['stock']) {
                    throw new DomainException(
                        '“' . $item['product_name'] . '” · ' . $item['color'] . ' · Size ' . (int) $item['size']
                        . ' chỉ còn ' . (int) $item['stock'] . ' đôi. Vui lòng cập nhật giỏ hàng.'
                    );
                }
                $total += (int) $item['price'] * (int) $item['quantity'];
            }

            $insertOrder = $pdo->prepare(
                'INSERT INTO orders (user_id, receiver_name, receiver_phone, shipping_address, note, payment_method, total_amount, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, "pending")'
            );
            $insertOrder->execute([
                $userId,
                $form['receiver_name'],
                $form['receiver_phone'],
                $form['shipping_address'],
                $form['note'] !== '' ? $form['note'] : null,
                $form['payment_method'],
                $total,
            ]);
            $orderId = (int) $pdo->lastInsertId();

            record_order_history($pdo, $orderId, 'pending', 'Đơn hàng được tạo', null, 0);

            $insertItem = $pdo->prepare(
                'INSERT INTO order_items (order_id, variant_id, quantity, unit_price) VALUES (?, ?, ?, ?)'
            );
            $decreaseStock = $pdo->prepare(
                'UPDATE product_variants SET stock = stock - ? WHERE variant_id = ? AND stock >= ?'
            );

            foreach ($lockedItems as $item) {
                $insertItem->execute([$orderId, (int) $item['variant_id'], (int) $item['quantity'], (int) $item['price']]);
                $decreaseStock->execute([(int) $item['quantity'], (int) $item['variant_id'], (int) $item['quantity']]);

                if ($decreaseStock->rowCount() !== 1) {
                    throw new DomainException('Tồn kho vừa thay đổi. Vui lòng kiểm tra lại giỏ hàng.');
                }
            }

            $clearCart = $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?');
            $clearCart->execute([$userId]);

            $pdo->commit();
        } catch (DomainException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $generalError = $e->getMessage();
            $items = $fetchCart();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $generalError = 'Không thể tạo đơn hàng lúc này. Vui lòng thử lại.';
            $items = $fetchCart();
        }

        if ($generalError === '' && isset($orderId)) {
            flash('success', 'Đặt hàng thành công! Mã đơn hàng của bạn là ' . order_code($orderId) . '. Theo dõi trạng thái trong mục Đơn hàng.');
            redirect('order_detail.php?id=' . $orderId);
        }
    }
}

$subtotal = 0;
$itemCount = 0;
$stockIssue = false;
foreach ($items as $item) {
    $subtotal += (int) $item['price'] * (int) $item['quantity'];
    $itemCount += (int) $item['quantity'];
    if (!(int) $item['is_active'] || (int) $item['quantity'] > (int) $item['stock']) {
        $stockIssue = true;
    }
}

$pageTitle = 'Thanh toán';
$active = '';

require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-head">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Trang chủ</a>
            <span class="sep" aria-hidden="true">/</span>
            <a href="<?= url('cart.php') ?>">Giỏ hàng</a>
            <span class="sep" aria-hidden="true">/</span>
            <span class="current">Thanh toán</span>
        </nav>
        <h1>Thanh toán</h1>
        <p>Kiểm tra thông tin giao hàng và chọn cách thanh toán phù hợp.</p>
    </div>

    <form class="checkout-layout" method="post" action="<?= url('checkout.php') ?>" novalidate>
        <?= csrf_field() ?>

        <div>
            <?php if ($generalError !== ''): ?>
                <div class="alert alert-error" style="margin-bottom:16px" role="alert">
                    <span class="alert-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
                    </span>
                    <p><?= e($generalError) ?></p>
                </div>
            <?php elseif ($stockIssue): ?>
                <div class="alert alert-error" style="margin-bottom:16px" role="alert">
                    <span class="alert-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
                    </span>
                    <p>Một số sản phẩm đã hết hàng hoặc vượt tồn kho. <a href="<?= url('cart.php') ?>" style="text-decoration:underline">Quay lại giỏ hàng</a> để cập nhật.</p>
                </div>
            <?php endif; ?>

            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Thông tin người nhận</h2>
                        <p>Chúng tôi sẽ liên hệ trước khi giao hàng.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field<?= isset($errors['receiver_name']) ? ' has-error' : '' ?>">
                        <label for="receiver_name">Họ và tên</label>
                        <input type="text" id="receiver_name" name="receiver_name" value="<?= e($form['receiver_name']) ?>" autocomplete="name" maxlength="100" required>
                        <?php if (isset($errors['receiver_name'])): ?><span class="field-error"><?= e($errors['receiver_name']) ?></span><?php endif; ?>
                    </div>

                    <div class="field<?= isset($errors['receiver_phone']) ? ' has-error' : '' ?>">
                        <label for="receiver_phone">Số điện thoại</label>
                        <input type="tel" id="receiver_phone" name="receiver_phone" value="<?= e($form['receiver_phone']) ?>" autocomplete="tel" maxlength="15" placeholder="0912345678" required>
                        <?php if (isset($errors['receiver_phone'])): ?><span class="field-error"><?= e($errors['receiver_phone']) ?></span><?php endif; ?>
                    </div>

                    <div class="field full<?= isset($errors['shipping_address']) ? ' has-error' : '' ?>">
                        <label for="shipping_address">Địa chỉ giao hàng</label>
                        <input type="text" id="shipping_address" name="shipping_address" value="<?= e($form['shipping_address']) ?>" autocomplete="street-address" maxlength="255" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố" required>
                        <?php if (isset($errors['shipping_address'])): ?><span class="field-error"><?= e($errors['shipping_address']) ?></span><?php endif; ?>
                    </div>

                    <div class="field full<?= isset($errors['note']) ? ' has-error' : '' ?>">
                        <label for="note">Ghi chú cho đơn hàng <span style="text-transform:none;letter-spacing:0;font-weight:400">(không bắt buộc)</span></label>
                        <textarea id="note" name="note" maxlength="255" placeholder="Ví dụ: giao giờ hành chính, gọi trước khi giao..."><?= e($form['note']) ?></textarea>
                        <?php if (isset($errors['note'])): ?><span class="field-error"><?= e($errors['note']) ?></span><?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Phương thức thanh toán</h2>
                        <p>Chọn cách thanh toán thuận tiện nhất với bạn.</p>
                    </div>
                </div>

                <div class="pay-options">
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="cod"<?= $form['payment_method'] === 'cod' ? ' checked' : '' ?>>
                        <div>
                            <strong>Thanh toán khi nhận hàng (COD)</strong>
                            <span>Kiểm tra hàng, sau đó thanh toán trực tiếp cho nhân viên giao hàng.</span>
                        </div>
                    </label>
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="bank_transfer"<?= $form['payment_method'] === 'bank_transfer' ? ' checked' : '' ?>>
                        <div>
                            <strong>Chuyển khoản ngân hàng</strong>
                            <span>Thông tin tài khoản và nội dung chuyển khoản hiển thị sau khi đặt hàng.</span>
                        </div>
                    </label>
                </div>

                <div class="bank-hint" data-bank-hint hidden>
                    <strong>Bạn đã chọn chuyển khoản</strong>
                    <p>Vui lòng chuyển khoản trong vòng 24 giờ sau khi đặt hàng. Thông tin nhận tiền sẽ có ở trang chi tiết đơn hàng, nội dung chuyển khoản ghi mã đơn hàng.</p>
                </div>

                <?php if (isset($errors['payment_method'])): ?>
                    <span class="field-error"><?= e($errors['payment_method']) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <aside class="summary">
            <h2>Đơn hàng của bạn</h2>

            <div class="checkout-items">
                <?php foreach ($items as $item): ?>
                    <div class="checkout-item">
                        <img src="<?= e(product_image($item['image_url'])) ?>" alt="<?= e($item['product_name']) ?>">
                        <div class="checkout-item-info">
                            <strong><?= e($item['product_name']) ?></strong>
                            <span><?= e($item['color']) ?> · Size <?= (int) $item['size'] ?> · SL <?= (int) $item['quantity'] ?></span>
                        </div>
                        <span class="checkout-item-price"><?= money((int) $item['price'] * (int) $item['quantity']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="summary-row">
                <span>Tạm tính (<?= $itemCount ?> sản phẩm)</span>
                <strong><?= money($subtotal) ?></strong>
            </div>
            <div class="summary-row">
                <span>Phí vận chuyển</span>
                <span class="free">Miễn phí</span>
            </div>
            <div class="summary-total">
                <span>Tổng cộng</span>
                <strong><?= money($subtotal) ?></strong>
            </div>

            <button class="btn btn-accent btn-lg btn-block" type="submit"<?= $stockIssue ? ' disabled' : '' ?>>
                Đặt hàng
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </button>
            <p class="summary-note">Bằng việc đặt hàng, bạn đồng ý với chính sách đổi trả và bảo mật của BuySneak. <a href="<?= url('cart.php') ?>">Quay lại giỏ hàng</a></p>
        </aside>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
