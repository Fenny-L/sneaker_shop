<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pdo = db();

$revenue = (float) $pdo->query('SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status <> "cancelled"')->fetchColumn();
$totalOrders = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$pendingOrders = (int) $pdo->query('SELECT COUNT(*) FROM orders WHERE status = "pending"')->fetchColumn();
$activeProducts = (int) $pdo->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn();
$totalCustomers = (int) $pdo->query('SELECT COUNT(*) FROM users WHERE role = "customer"')->fetchColumn();
$totalStock = (int) $pdo->query('SELECT COALESCE(SUM(stock), 0) FROM product_variants')->fetchColumn();

$recentOrders = $pdo->query(
    'SELECT o.order_id, o.receiver_name, o.total_amount, o.status, o.created_at, u.email
     FROM orders o
     JOIN users u ON u.user_id = o.user_id
     ORDER BY o.created_at DESC, o.order_id DESC
     LIMIT 6'
)->fetchAll();

$lowStock = $pdo->query(
    'SELECT v.variant_id, v.color, v.size, v.stock, p.product_id, p.product_name, p.image_url
     FROM product_variants v
     JOIN products p ON p.product_id = v.product_id
     WHERE p.is_active = 1 AND v.stock <= 3
     ORDER BY v.stock ASC, p.product_name ASC
     LIMIT 7'
)->fetchAll();

$pageTitle = 'Tổng quan';
$adminActive = 'dashboard';

require __DIR__ . '/includes/header.php';
?>

<div class="admin-topbar">
    <div>
        <h1>Tổng quan</h1>
        <p class="sub">Tình hình kinh doanh của BuySneak · <?= date_vn(date('Y-m-d H:i:s')) ?></p>
    </div>
    <div class="admin-topbar-actions">
        <a class="btn btn-outline btn-sm" href="<?= url('admin/orders.php?status=pending') ?>">Đơn chờ xử lý</a>
        <a class="btn btn-primary btn-sm" href="<?= url('admin/product_form.php') ?>">+ Thêm sản phẩm</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat is-dark">
        <div class="stat-label">Doanh thu</div>
        <div class="stat-value"><?= money($revenue) ?></div>
        <div class="stat-meta">Không tính đơn đã hủy</div>
    </div>
    <div class="stat">
        <div class="stat-label">Đơn hàng</div>
        <div class="stat-value"><?= $totalOrders ?></div>
        <div class="stat-meta"><?= $pendingOrders ?> đơn chờ xác nhận</div>
    </div>
    <div class="stat">
        <div class="stat-label">Sản phẩm đang bán</div>
        <div class="stat-value"><?= $activeProducts ?></div>
        <div class="stat-meta"><?= number_format($totalStock, 0, ',', '.') ?> đôi trong kho</div>
    </div>
    <div class="stat">
        <div class="stat-label">Khách hàng</div>
        <div class="stat-value"><?= $totalCustomers ?></div>
        <div class="stat-meta">Tài khoản đã đăng ký</div>
    </div>
</div>

<div class="admin-grid">
    <div class="panel panel-flush">
        <div class="panel-head">
            <div>
                <h2>Đơn hàng gần đây</h2>
                <p>6 đơn mới nhất trên hệ thống.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= url('admin/orders.php') ?>">Xem tất cả</a>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Đơn hàng</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$recentOrders): ?>
                        <tr class="empty-row"><td colspan="5">Chưa có đơn hàng nào.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>
                                <strong><?= order_code((int) $order['order_id']) ?></strong><br>
                                <small style="color:var(--muted)"><?= date_vn($order['created_at'], false) ?></small>
                            </td>
                            <td>
                                <?= e($order['receiver_name']) ?><br>
                                <small style="color:var(--muted)"><?= e($order['email']) ?></small>
                            </td>
                            <td class="num"><?= money($order['total_amount']) ?></td>
                            <td><span class="badge badge-<?= e($order['status']) ?>"><?= e(status_label($order['status'])) ?></span></td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-outline btn-sm" href="<?= url('admin/order_detail.php?id=' . (int) $order['order_id']) ?>">Xem</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>Sắp hết hàng</h2>
                <p>Phân loại còn 3 đôi trở xuống.</p>
            </div>
        </div>

        <?php if (!$lowStock): ?>
            <p style="color:var(--muted);font-size:13.5px">Tồn kho đang ổn định. Không có phân loại nào sắp hết.</p>
        <?php else: ?>
            <div class="low-stock-list">
                <?php foreach ($lowStock as $variant): ?>
                    <div class="low-stock-item">
                        <img src="<?= e(product_image($variant['image_url'])) ?>" alt="">
                        <div class="info">
                            <strong><?= e($variant['product_name']) ?></strong>
                            <span><?= e($variant['color']) ?> · Size <?= (int) $variant['size'] ?></span>
                        </div>
                        <span class="qty-tag<?= (int) $variant['stock'] === 0 ? ' is-out' : '' ?>">
                            <?= (int) $variant['stock'] === 0 ? 'Hết hàng' : 'Còn ' . (int) $variant['stock'] ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
            <a class="btn btn-outline btn-sm btn-block" style="margin-top:16px" href="<?= url('admin/product_form.php?id=' . (int) $lowStock[0]['product_id']) ?>">Cập nhật tồn kho</a>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
