<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pdo = db();

$q = trim((string) ($_GET['q'] ?? ''));
$status = (string) ($_GET['status'] ?? 'all');
if (!in_array($status, ['all', 'active', 'inactive'], true)) {
    $status = 'all';
}
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;

$where = [];
$params = [];

if ($q !== '') {
    $where[] = '(p.product_name LIKE ? OR b.brand_name LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
if ($status === 'active') {
    $where[] = 'p.is_active = 1';
} elseif ($status === 'inactive') {
    $where[] = 'p.is_active = 0';
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p JOIN brands b ON b.brand_id = p.brand_id {$whereSql}");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
    "SELECT p.product_id, p.product_name, p.price, p.image_url, p.is_active, p.created_at,
            b.brand_name,
            COALESCE(SUM(v.stock), 0) AS total_stock,
            COUNT(v.variant_id) AS variant_count
     FROM products p
     JOIN brands b ON b.brand_id = p.brand_id
     LEFT JOIN product_variants v ON v.product_id = p.product_id
     {$whereSql}
     GROUP BY p.product_id
     ORDER BY p.created_at DESC, p.product_id DESC
     LIMIT {$perPage} OFFSET {$offset}"
);
$stmt->execute($params);
$products = $stmt->fetchAll();

function admin_products_url(int $page, string $q, string $status): string
{
    $params = [];
    if ($q !== '') $params['q'] = $q;
    if ($status !== 'all') $params['status'] = $status;
    if ($page > 1) $params['page'] = $page;

    return url('admin/products.php' . ($params ? '?' . http_build_query($params) : ''));
}

$pageTitle = 'Sản phẩm';
$adminActive = 'products';

require __DIR__ . '/includes/header.php';
?>

<div class="admin-topbar">
    <div>
        <h1>Sản phẩm</h1>
        <p class="sub"><?= $total ?> sản phẩm trong hệ thống. Quản lý thông tin, giá bán và tồn kho theo từng phân loại.</p>
    </div>
    <div class="admin-topbar-actions">
        <a class="btn btn-primary btn-sm" href="<?= url('admin/product_form.php') ?>">+ Thêm sản phẩm</a>
    </div>
</div>

<form class="admin-filters" method="get" action="<?= url('admin/products.php') ?>">
    <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
        <div class="search-box">
            <button type="submit" aria-label="Tìm kiếm">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </button>
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm sản phẩm, thương hiệu..." aria-label="Tìm kiếm sản phẩm">
        </div>
        <select class="select" name="status" data-autosubmit aria-label="Lọc theo trạng thái">
            <option value="all"<?= selected($status, 'all') ?>>Tất cả trạng thái</option>
            <option value="active"<?= selected($status, 'active') ?>>Đang bán</option>
            <option value="inactive"<?= selected($status, 'inactive') ?>>Đang ẩn</option>
        </select>
        <?php if ($q !== '' || $status !== 'all'): ?>
            <a class="btn btn-ghost btn-sm" href="<?= url('admin/products.php') ?>">Xóa lọc</a>
        <?php endif; ?>
    </div>
</form>

<div class="panel panel-flush">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th style="text-align:right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$products): ?>
                    <tr class="empty-row">
                        <td colspan="5">
                            Không có sản phẩm phù hợp.
                            <a href="<?= url('admin/product_form.php') ?>" style="text-decoration:underline">Thêm sản phẩm mới</a>.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($products as $product): ?>
                    <?php $pid = (int) $product['product_id']; ?>
                    <tr>
                        <td>
                            <div class="cell-product">
                                <img class="thumb" src="<?= e(product_image($product['image_url'])) ?>" alt="">
                                <div>
                                    <strong><?= e($product['product_name']) ?></strong>
                                    <small><?= e($product['brand_name']) ?> · <?= (int) $product['variant_count'] ?> phân loại</small>
                                </div>
                            </div>
                        </td>
                        <td class="num"><?= money($product['price']) ?></td>
                        <td class="num">
                            <?php $stock = (int) $product['total_stock']; ?>
                            <span<?= $stock === 0 ? ' style="color:var(--red);font-weight:600"' : '' ?>><?= $stock ?></span>
                            <small style="color:var(--muted)"> đôi</small>
                        </td>
                        <td>
                            <?php if ((int) $product['is_active'] === 1): ?>
                                <span class="badge badge-delivered">Đang bán</span>
                            <?php else: ?>
                                <span class="badge badge-neutral">Đang ẩn</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="actions">
                                <form class="inline-form" method="post" action="<?= url('admin/product_toggle.php') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= $pid ?>">
                                    <input type="hidden" name="next" value="<?= e('admin/products.php?' . http_build_query(array_filter(['q' => $q, 'status' => $status !== 'all' ? $status : '', 'page' => $page > 1 ? $page : '']))) ?>">
                                    <button class="btn btn-outline btn-sm" type="submit"><?= (int) $product['is_active'] === 1 ? 'Ẩn' : 'Hiện' ?></button>
                                </form>
                                <a class="btn btn-outline btn-sm" href="<?= url('admin/product_form.php?id=' . $pid) ?>">Sửa</a>
                                <form class="inline-form" method="post" action="<?= url('admin/product_delete.php') ?>" data-confirm="Xóa vĩnh viễn sản phẩm này? Thao tác không thể hoàn tác." data-confirm-tone="danger">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= $pid ?>">
                                    <input type="hidden" name="next" value="<?= e('admin/products.php?' . http_build_query(array_filter(['q' => $q, 'status' => $status !== 'all' ? $status : '', 'page' => $page > 1 ? $page : '']))) ?>">
                                    <button class="btn btn-danger-outline btn-sm" type="submit">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <span class="pagination-info">Trang <?= $page ?> / <?= $totalPages ?> · <?= $total ?> sản phẩm</span>
            <div class="pagination-links">
                <?php if ($page > 1): ?>
                    <a href="<?= e(admin_products_url($page - 1, $q, $status)) ?>" aria-label="Trang trước">‹</a>
                <?php else: ?>
                    <span class="is-disabled" aria-hidden="true">‹</span>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="is-current" aria-current="page"><?= $i ?></span>
                    <?php else: ?>
                        <a href="<?= e(admin_products_url($i, $q, $status)) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?= e(admin_products_url($page + 1, $q, $status)) ?>" aria-label="Trang sau">›</a>
                <?php else: ?>
                    <span class="is-disabled" aria-hidden="true">›</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
