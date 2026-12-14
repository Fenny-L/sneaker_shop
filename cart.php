<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

require_login();

$pdo = db();
$user = auth_user();
$userId = (int) $user['user_id'];

$stmt = $pdo->prepare(
    'SELECT ci.cart_item_id, ci.variant_id, ci.quantity,
            v.color, v.size, v.stock,
            p.product_id, p.product_name, p.price, p.image_url, p.is_active
     FROM cart_items ci
     JOIN product_variants v ON v.variant_id = ci.variant_id
     JOIN products p ON p.product_id = v.product_id
     WHERE ci.user_id = ?
     ORDER BY ci.added_at DESC, ci.cart_item_id DESC'
);
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

$subtotal = 0;
$itemCount = 0;
$hasIssue = false;

foreach ($items as $item) {
    $subtotal += (int) $item['price'] * (int) $item['quantity'];
    $itemCount += (int) $item['quantity'];

    if (!(int) $item['is_active'] || (int) $item['quantity'] > (int) $item['stock']) {
        $hasIssue = true;
    }
}

$pageTitle = 'Giỏ hàng';
$active = '';

require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-head">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Trang chủ</a>
            <span class="sep" aria-hidden="true">/</span>
            <span class="current">Giỏ hàng</span>
        </nav>
        <h1>Giỏ hàng của bạn</h1>
        <?php if ($items): ?>
            <p><?= $itemCount ?> sản phẩm trong giỏ. Kiểm tra kỹ màu và size trước khi thanh toán.</p>
        <?php endif; ?>
    </div>

    <?php if (!$items): ?>
        <div class="empty-state">
            <span class="empty-icon" aria-hidden="true">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </span>
            <h2>Giỏ hàng đang trống</h2>
            <p>Hãy chọn một đôi giày ưng ý — chúng tôi giữ mọi thứ sẵn sàng cho bạn.</p>
            <a class="btn btn-primary" href="<?= url('products.php') ?>">Khám phá sản phẩm</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div>
                <?php if ($hasIssue): ?>
                    <div class="alert alert-error" style="margin-bottom:16px">
                        <span class="alert-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
                        </span>
                        <p>Một số sản phẩm đã hết hàng hoặc vượt quá tồn kho. Vui lòng cập nhật số lượng hoặc xóa trước khi thanh toán.</p>
                    </div>
                <?php endif; ?>

                <div class="cart-list">
                    <?php foreach ($items as $item): ?>
                        <?php
                        $lineTotal = (int) $item['price'] * (int) $item['quantity'];
                        $lineIssue = !(int) $item['is_active'] || (int) $item['quantity'] > (int) $item['stock'];
                        ?>
                        <div class="cart-item">
                            <a class="cart-thumb" href="<?= url('product.php?id=' . (int) $item['product_id']) ?>">
                                <img src="<?= e(product_image($item['image_url'])) ?>" alt="<?= e($item['product_name']) ?>">
                            </a>

                            <div class="cart-body">
                                <a class="cart-name" href="<?= url('product.php?id=' . (int) $item['product_id']) ?>">
                                    <?= e($item['product_name']) ?>
                                </a>
                                <div class="cart-variant">Màu <?= e($item['color']) ?> · Size <?= (int) $item['size'] ?></div>
                                <div class="cart-unit"><?= money($item['price']) ?> / đôi</div>
                                <?php if (!(int) $item['is_active']): ?>
                                    <div class="cart-warn">Sản phẩm đã ngừng bán — vui lòng xóa khỏi giỏ.</div>
                                <?php elseif ((int) $item['quantity'] > (int) $item['stock']): ?>
                                    <div class="cart-warn">Chỉ còn <?= (int) $item['stock'] ?> đôi — vui lòng giảm số lượng.</div>
                                <?php endif; ?>
                            </div>

                            <div class="cart-item-side">
                                <div class="cart-line-total"><?= money($lineTotal) ?></div>
                                <div class="cart-item-controls">
                                    <form method="post" action="<?= url('cart_update.php') ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="cart_item_id" value="<?= (int) $item['cart_item_id'] ?>">
                                        <div class="qty qty-sm" data-qty data-max="<?= max(1, (int) $item['stock']) ?>">
                                            <button type="button" data-step="-1" aria-label="Giảm số lượng">−</button>
                                            <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>"
                                                   min="1" max="<?= max(1, (int) $item['stock']) ?>" data-cart-qty
                                                   aria-label="Số lượng <?= e($item['product_name']) ?>">
                                            <button type="button" data-step="1" aria-label="Tăng số lượng">+</button>
                                        </div>
                                        <noscript><button type="submit" class="cart-remove">Cập nhật</button></noscript>
                                    </form>

                                    <form method="post" action="<?= url('cart_remove.php') ?>" data-confirm="Xóa sản phẩm này khỏi giỏ hàng?" data-confirm-tone="danger">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="cart_item_id" value="<?= (int) $item['cart_item_id'] ?>">
                                        <button type="submit" class="cart-remove">Xóa</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <p style="margin-top:16px">
                    <a class="link-arrow" href="<?= url('products.php') ?>">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                        Tiếp tục mua sắm
                    </a>
                </p>
            </div>

            <aside class="summary">
                <h2>Tóm tắt đơn hàng</h2>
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

                <?php if ($hasIssue): ?>
                    <button class="btn btn-primary btn-lg btn-block is-disabled" type="button" disabled>Tiến hành thanh toán</button>
                    <p class="summary-note">Vui lòng xử lý sản phẩm hết hàng hoặc vượt tồn kho trước khi thanh toán.</p>
                <?php else: ?>
                    <a class="btn btn-primary btn-lg btn-block" href="<?= url('checkout.php') ?>">Tiến hành thanh toán</a>
                    <p class="summary-note">Thanh toán khi nhận hàng (COD) hoặc chuyển khoản. Đổi trả miễn phí trong 30 ngày.</p>
                <?php endif; ?>
            </aside>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
