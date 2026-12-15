<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pdo = db();

$statuses = ['pending', 'confirmed', 'shipping', 'delivered', 'cancelled'];
$status = (string) ($_GET['status'] ?? 'all');
if ($status !== 'all' && !in_array($status, $statuses, true)) {
    $status = 'all';
}
$q = trim((string) ($_GET['q'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 15;

$where = [];
$params = [];

if ($status !== 'all') {
    $where[] = 'o.status = ?';
    $params[] = $status;
}
if ($q !== '') {
    $where[] = '(CAST(o.order_id AS CHAR) LIKE ? OR o.receiver_name LIKE ? OR o.receiver_phone LIKE ? OR u.email LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like);
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders o JOIN users u ON u.user_id = o.user_id {$whereSql}");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
    "SELECT o.order_id, o.receiver_name, o.receiver_phone, o.total_amount, o.payment_method,
            o.status, o.note, o.created_at, u.email,
            COALESCE(SUM(oi.quantity), 0) AS total_qty
     FROM orders o
     JOIN users u ON u.user_id = o.user_id
     LEFT JOIN order_items oi ON oi.order_id = o.order_id
     {$whereSql}
     GROUP BY o.order_id
     ORDER BY o.created_at DESC, o.order_id DESC
     LIMIT {$perPage} OFFSET {$offset}"
);
$stmt->execute($params);
$orders = $stmt->fetchAll();

function admin_orders_url(int $page, string $q, string $status): string
{
    $params = [];
    if ($q !== '') $params['q'] = $q;
    if ($status !== 'all') $params['status'] = $status;
    if ($page > 1) $params['page'] = $page;

    return url('admin/orders.php' . ($params ? '?' . http_build_query($params) : ''));
}

$pageTitle = 'Đơn hàng';
$adminActive = 'orders';

require __DIR__ . '/includes/header.php';
?>

<div class="admin-topbar">
    <div>
        <h1>Đơn hàng</h1>
        <p class="sub"><?= $total ?> đơn hàng. Xác nhận, cập nhật vận chuyển và xử lý hủy đơn cho khách.</p>
    </div>
</div>

<form class="admin-filters" method="get" action="<?= url('admin/orders.php') ?>">
    <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
        <div class="search-box">
            <button type="submit" aria-label="Tìm kiếm">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </button>
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Mã đơn, tên, SĐT, email..." aria-label="Tìm kiếm đơn hàng">
        </div>
        <select class="select" name="status" data-autosubmit aria-label="Lọc theo trạng thái">
            <option value="all"<?= selected($status, 'all') ?>>Tất cả trạng thái</option>
            <?php foreach ($statuses as $s): ?>
                <option value="<?= e($s) ?>"<?= selected($status, $s) ?>><?= e(status_label($s)) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if ($q !== '' || $status !== 'all'): ?>
            <a class="btn btn-ghost btn-sm" href="<?= url('admin/orders.php') ?>">Xóa lọc</a>
        <?php endif; ?>
    </div>
</form>

<div class="panel panel-flush">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Đơn hàng</th>
                    <th>Khách hàng</th>
                    <th>Ghi chú</th>
                    <th>Sản phẩm</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$orders): ?>
                    <tr class="empty-row"><td colspan="8">Không có đơn hàng phù hợp bộ lọc.</td></tr>
                <?php endif; ?>

                <?php foreach ($orders as $order): ?>
                    <?php $oid = (int) $order['order_id']; ?>
                    <tr>
                        <td>
                            <strong><?= order_code($oid) ?></strong><br>
                            <small style="color:var(--muted)"><?= date_vn($order['created_at']) ?></small>
                        </td>
                        <td>
                            <?= e($order['receiver_name']) ?><br>
                            <small style="color:var(--muted)"><?= e($order['receiver_phone']) ?> · <?= e($order['email']) ?></small>
                        </td>
                        <td class="note-cell">
                            <?php if (!empty($order['note'])): ?>
                                <span title="<?= e($order['note']) ?>"><?= e($order['note']) ?></span>
                            <?php else: ?>
                                <span class="note-empty">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="num"><?= (int) $order['total_qty'] ?> đôi</td>
                        <td class="num"><strong><?= money($order['total_amount']) ?></strong></td>
                        <td><small><?= $order['payment_method'] === 'cod' ? 'COD' : 'Chuyển khoản' ?></small></td>
                        <td><span class="badge badge-<?= e($order['status']) ?>"><?= e(status_label($order['status'])) ?></span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-outline btn-sm" href="<?= url('admin/order_detail.php?id=' . $oid) ?>">Chi tiết</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <span class="pagination-info">Trang <?= $page ?> / <?= $totalPages ?> · <?= $total ?> đơn hàng</span>
            <div class="pagination-links">
                <?php if ($page > 1): ?>
                    <a href="<?= e(admin_orders_url($page - 1, $q, $status)) ?>" aria-label="Trang trước">‹</a>
                <?php else: ?>
                    <span class="is-disabled" aria-hidden="true">‹</span>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="is-current" aria-current="page"><?= $i ?></span>
                    <?php else: ?>
                        <a href="<?= e(admin_orders_url($i, $q, $status)) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?= e(admin_orders_url($page + 1, $q, $status)) ?>" aria-label="Trang sau">›</a>
                <?php else: ?>
                    <span class="is-disabled" aria-hidden="true">›</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
