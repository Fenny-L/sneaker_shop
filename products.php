<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

$pdo = db();
$brands = $pdo->query('SELECT brand_id, brand_name FROM brands ORDER BY brand_id')->fetchAll();

$brandId = isset($_GET['brand']) ? max(0, (int) $_GET['brand']) : 0;
$q = trim((string) ($_GET['q'] ?? ''));
$q = mb_substr($q, 0, 80, 'UTF-8');

$sortMap = [
    'featured'  => 'p.product_id ASC',
    'newest'    => 'p.product_id DESC',
    'price_asc' => 'p.price ASC, p.product_id ASC',
    'price_desc'=> 'p.price DESC, p.product_id ASC',
    'name_asc'  => 'p.product_name ASC',
];
$sort = (string) ($_GET['sort'] ?? 'featured');
if (!isset($sortMap[$sort])) {
    $sort = 'featured';
}

$where = ['p.is_active = 1'];
$params = [];

if ($brandId > 0) {
    $where[] = 'p.brand_id = ?';
    $params[] = $brandId;
}
if ($q !== '') {
    $where[] = '(p.product_name LIKE ? OR b.brand_name LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
}

$sql = 'SELECT p.product_id, p.product_name, p.price, p.image_url,
               b.brand_id, b.brand_name, COALESCE(SUM(v.stock), 0) AS total_stock
        FROM products p
        JOIN brands b ON b.brand_id = p.brand_id
        LEFT JOIN product_variants v ON v.product_id = p.product_id
        WHERE ' . implode(' AND ', $where) . '
        GROUP BY p.product_id, p.product_name, p.price, p.image_url, b.brand_id, b.brand_name
        ORDER BY ' . $sortMap[$sort];

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$colorCounts = [];
foreach ($pdo->query('SELECT product_id, COUNT(DISTINCT color) AS colors FROM product_variants GROUP BY product_id') as $row) {
    $colorCounts[(int) $row['product_id']] = (int) $row['colors'];
}

$brandName = '';
foreach ($brands as $brand) {
    if ((int) $brand['brand_id'] === $brandId) {
        $brandName = $brand['brand_name'];
    }
}

/** Giữ bộ lọc hiện tại khi chuyển thương hiệu. */
function shop_url(int $brandId, string $q, string $sort): string
{
    $params = [];
    if ($brandId > 0) $params['brand'] = $brandId;
    if ($q !== '') $params['q'] = $q;
    if ($sort !== 'featured') $params['sort'] = $sort;

    return url('products.php' . ($params ? '?' . http_build_query($params) : ''));
}

$pageTitle = $brandName !== '' ? $brandName : 'Sản phẩm';
$active = 'shop';

require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-head">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Trang chủ</a>
            <span class="sep" aria-hidden="true">/</span>
            <span class="current"><?= $brandName !== '' ? e($brandName) : 'Sản phẩm' ?></span>
        </nav>
        <h1><?= $brandName !== '' ? 'Giày ' . e($brandName) : 'Tất cả sản phẩm' ?></h1>
        <p>Chọn đúng màu, đúng size — chúng tôi lo phần còn lại.</p>
    </div>

    <div class="toolbar">
        <div class="chips">
            <a class="chip<?= $brandId === 0 ? ' is-active' : '' ?>" href="<?= shop_url(0, $q, $sort) ?>">Tất cả</a>
            <?php foreach ($brands as $brand): ?>
                <a class="chip<?= (int) $brand['brand_id'] === $brandId ? ' is-active' : '' ?>"
                   href="<?= shop_url((int) $brand['brand_id'], $q, $sort) ?>"><?= e($brand['brand_name']) ?></a>
            <?php endforeach; ?>
        </div>

        <form class="toolbar-right" method="get" action="<?= url('products.php') ?>">
            <?php if ($brandId > 0): ?>
                <input type="hidden" name="brand" value="<?= $brandId ?>">
            <?php endif; ?>
            <div class="search-box">
                <button type="submit" aria-label="Tìm kiếm">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                </button>
                <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm tên giày, thương hiệu..." aria-label="Tìm kiếm sản phẩm">
            </div>
            <select class="select" name="sort" data-autosubmit aria-label="Sắp xếp sản phẩm">
                <option value="featured"<?= selected($sort, 'featured') ?>>Nổi bật</option>
                <option value="newest"<?= selected($sort, 'newest') ?>>Mới nhất</option>
                <option value="price_asc"<?= selected($sort, 'price_asc') ?>>Giá thấp đến cao</option>
                <option value="price_desc"<?= selected($sort, 'price_desc') ?>>Giá cao đến thấp</option>
                <option value="name_asc"<?= selected($sort, 'name_asc') ?>>Tên A – Z</option>
            </select>
        </form>
    </div>

    <p class="result-count">
        <strong><?= count($products) ?></strong> sản phẩm
        <?php if ($q !== ''): ?>
            cho “<?= e($q) ?>”
        <?php endif; ?>
        <?php if ($brandName !== ''): ?>
            · thương hiệu <?= e($brandName) ?>
        <?php endif; ?>
    </p>

    <?php if (!$products): ?>
        <div class="empty-state">
            <span class="empty-icon" aria-hidden="true">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            </span>
            <h2>Không tìm thấy sản phẩm phù hợp</h2>
            <p>Thử từ khoá khác hoặc xem toàn bộ bộ sưu tập của BuySneak.</p>
            <a class="btn btn-primary" href="<?= url('products.php') ?>">Xem tất cả sản phẩm</a>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <a class="product-card" href="<?= url('product.php?id=' . (int) $product['product_id']) ?>">
                    <div class="product-media">
                        <img src="<?= e(product_image($product['image_url'])) ?>" alt="<?= e($product['product_name']) ?>" loading="lazy">
                        <?php if ((int) $product['total_stock'] <= 0): ?>
                            <span class="product-oos">Hết hàng</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <span class="product-brand"><?= e($product['brand_name']) ?></span>
                        <span class="product-name"><?= e($product['product_name']) ?></span>
                        <span class="product-colors">
                            <?= (int) ($colorCounts[(int) $product['product_id']] ?? 0) ?> màu ·
                            <?= (int) $product['total_stock'] > 0 ? 'Sẵn hàng' : 'Tạm hết' ?>
                        </span>
                        <span class="product-price"><?= money($product['price']) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
