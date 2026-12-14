<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

$pdo = db();
$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare(
    'SELECT p.*, b.brand_name
     FROM products p
     JOIN brands b ON b.brand_id = p.brand_id
     WHERE p.product_id = ? AND p.is_active = 1'
);
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    $pageTitle = 'Không tìm thấy sản phẩm';
    $active = 'shop';
    require __DIR__ . '/includes/header.php';
    ?>
    <div class="empty-state">
        <span class="empty-icon" aria-hidden="true">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        </span>
        <h2>Không tìm thấy sản phẩm</h2>
        <p>Sản phẩm có thể đã ngừng bán. Hãy xem những đôi giày khác của BuySneak.</p>
        <a class="btn btn-primary" href="<?= url('products.php') ?>">Xem tất cả sản phẩm</a>
    </div>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$stmt = $pdo->prepare('SELECT variant_id, color, size, stock FROM product_variants WHERE product_id = ? ORDER BY variant_id');
$stmt->execute([$productId]);
$variantRows = $stmt->fetchAll();

$variantsByColor = [];
$colors = [];
$sizes = [];
$totalStock = 0;

foreach ($variantRows as $variant) {
    $color = (string) $variant['color'];
    $size = (int) $variant['size'];
    $stock = (int) $variant['stock'];

    if (!isset($variantsByColor[$color])) {
        $variantsByColor[$color] = [];
        $colors[] = $color;
    }
    $variantsByColor[$color][(string) $size] = ['id' => (int) $variant['variant_id'], 'stock' => $stock];
    $sizes[$size] = true;
    $totalStock += $stock;
}

$sizes = array_keys($sizes);
sort($sizes);

$hasStockOverall = $totalStock > 0;
$initialColor = $colors[0] ?? '';
if (!$hasStockOverall) {
    foreach ($colors as $color) {
        foreach ($variantsByColor[$color] as $variant) {
            if ((int) $variant['stock'] > 0) {
                $initialColor = $color;
                break 2;
            }
        }
    }
}

$stmt = $pdo->prepare(
    'SELECT p.product_id, p.product_name, p.price, p.image_url, b.brand_name,
            COALESCE(SUM(v.stock), 0) AS total_stock
     FROM products p
     JOIN brands b ON b.brand_id = p.brand_id
     LEFT JOIN product_variants v ON v.product_id = p.product_id
     WHERE p.is_active = 1 AND p.brand_id = ? AND p.product_id <> ?
     GROUP BY p.product_id, p.product_name, p.price, p.image_url, b.brand_name
     ORDER BY p.product_id ASC
     LIMIT 4'
);
$stmt->execute([(int) $product['brand_id'], $productId]);
$related = $stmt->fetchAll();

// Bổ sung sản phẩm khác thương hiệu nếu cùng hãng chưa đủ 4 đôi,
// để hàng "Có thể bạn cũng thích" không bị trống.
if (count($related) < 4) {
    $exclude = array_merge([$productId], array_map(
        static fn (array $row): int => (int) $row['product_id'],
        $related
    ));
    $placeholders = implode(',', array_fill(0, count($exclude), '?'));
    $fillStmt = $pdo->prepare(
        "SELECT p.product_id, p.product_name, p.price, p.image_url, b.brand_name,
                COALESCE(SUM(v.stock), 0) AS total_stock
         FROM products p
         JOIN brands b ON b.brand_id = p.brand_id
         LEFT JOIN product_variants v ON v.product_id = p.product_id
         WHERE p.is_active = 1 AND p.product_id NOT IN ({$placeholders})
         GROUP BY p.product_id, p.product_name, p.price, p.image_url, b.brand_name
         ORDER BY total_stock DESC, p.product_id ASC
         LIMIT " . (4 - count($related))
    );
    $fillStmt->execute($exclude);
    $related = array_merge($related, $fillStmt->fetchAll());
}

$colorCounts = [];
foreach ($pdo->query('SELECT product_id, COUNT(DISTINCT color) AS colors FROM product_variants GROUP BY product_id') as $row) {
    $colorCounts[(int) $row['product_id']] = (int) $row['colors'];
}

function color_swatch(string $name): string
{
    $map = [
        'trắng' => '#f2f0ea', 'đen' => '#1d1d1d', 'xám' => '#9c9a94',
        'xanh navy' => '#1f2f4d', 'xanh lá' => '#3f7a4e', 'xanh' => '#3d6fa8',
        'đỏ' => '#b93a2c', 'kem' => '#e8ddc4', 'be' => '#d8c6a6',
        'nâu' => '#7a5230', 'hồng' => '#d98b9c', 'vàng' => '#d3a82f',
    ];

    $first = mb_strtolower(trim(explode('/', $name)[0]), 'UTF-8');
    $hex = $map[$first] ?? '#cfcbc2';

    return $hex;
}

$pageTitle = $product['product_name'];
$active = 'shop';

require __DIR__ . '/includes/header.php';
?>

<div class="container pdp">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= url('index.php') ?>">Trang chủ</a>
        <span class="sep" aria-hidden="true">/</span>
        <a href="<?= url('products.php') ?>">Sản phẩm</a>
        <span class="sep" aria-hidden="true">/</span>
        <a href="<?= url('products.php?brand=' . (int) $product['brand_id']) ?>"><?= e($product['brand_name']) ?></a>
        <span class="sep" aria-hidden="true">/</span>
        <span class="current"><?= e($product['product_name']) ?></span>
    </nav>

    <div class="pdp-grid">
        <div class="pdp-media">
            <img src="<?= e(product_image($product['image_url'])) ?>" alt="<?= e($product['product_name']) ?>" fetchpriority="high">
        </div>

        <div class="pdp-info">
            <a class="pdp-brand" href="<?= url('products.php?brand=' . (int) $product['brand_id']) ?>"><?= e($product['brand_name']) ?></a>
            <h1><?= e($product['product_name']) ?></h1>

            <div class="pdp-price-row">
                <span class="pdp-price"><?= money($product['price']) ?></span>
                <span class="pdp-tax">Đã bao gồm VAT</span>
            </div>

            <p class="pdp-desc"><?= e($product['description'] ?: 'Một đôi sneaker dễ phối, bền bỉ và phù hợp cho mọi ngày.') ?></p>

            <form method="post" action="<?= url('cart_add.php') ?>" data-product-picker>
                <?= csrf_field() ?>
                <input type="hidden" name="variant_id" value="" data-variant-input>
                <input type="hidden" name="next" value="product.php?id=<?= (int) $product['product_id'] ?>">

                <div class="option-group">
                    <div class="option-head">
                        <span class="option-label">Màu sắc</span>
                        <span class="option-value" data-color-label><?= e($initialColor) ?></span>
                    </div>
                    <div class="option-list">
                        <?php foreach ($colors as $color): ?>
                            <button type="button" class="option-btn color-btn" data-color="<?= e($color) ?>">
                                <span class="swatch" style="--sw: <?= e(color_swatch($color)) ?>" aria-hidden="true"></span>
                                <?= e($color) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="option-group">
                    <div class="option-head">
                        <span class="option-label">Kích thước (EU)</span>
                        <span class="option-value" data-size-label>Chọn size</span>
                    </div>
                    <div class="option-list">
                        <?php foreach ($sizes as $size): ?>
                            <button type="button" class="option-btn size-btn" data-size="<?= (int) $size ?>"><?= (int) $size ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="stock-hint <?= $hasStockOverall ? '' : 'is-out' ?>" data-stock-hint>
                    <?= $hasStockOverall ? 'Chọn màu và size để kiểm tra tồn kho.' : 'Sản phẩm tạm hết hàng.' ?>
                </div>

                <div class="purchase-row">
                    <div class="qty" data-qty data-max="1">
                        <button type="button" data-step="-1" aria-label="Giảm số lượng">−</button>
                        <input type="number" name="quantity" value="1" min="1" max="1" inputmode="numeric" aria-label="Số lượng">
                        <button type="button" data-step="1" aria-label="Tăng số lượng">+</button>
                    </div>
                    <button type="submit" class="btn btn-accent btn-lg" data-add-btn disabled>
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        Thêm vào giỏ
                    </button>
                </div>

                <script type="application/json" data-variant-data><?= json_encode($variantsByColor, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
            </form>

            <noscript>
                <form class="noscript-box" method="post" action="<?= url('cart_add.php') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="next" value="product.php?id=<?= (int) $product['product_id'] ?>">
                    <p class="field-hint" style="margin-bottom:8px">Chọn phân loại:</p>
                    <select name="variant_id" required aria-label="Phân loại">
                        <option value="">— Chọn màu &amp; size —</option>
                        <?php foreach ($variantRows as $variant): ?>
                            <?php if ((int) $variant['stock'] > 0): ?>
                                <option value="<?= (int) $variant['variant_id'] ?>">
                                    <?= e($variant['color']) ?> · Size <?= (int) $variant['size'] ?> (còn <?= (int) $variant['stock'] ?>)
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="quantity" value="1" min="1" max="99" aria-label="Số lượng" style="width:70px">
                    <button class="btn btn-primary btn-sm" type="submit">Thêm vào giỏ</button>
                </form>
            </noscript>

            <ul class="pdp-meta">
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4.5 6v6c0 4.5 3.1 7.7 7.5 9 4.4-1.3 7.5-4.5 7.5-9V6L12 3Z"/><path d="m9 12 2 2 4-4"/></svg>
                    Hàng chính hãng · Đầy đủ tem và hộp
                </li>
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h11v10H3z"/><path d="M14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="1.6"/><circle cx="17.5" cy="18" r="1.6"/></svg>
                    Miễn phí giao hàng toàn quốc
                </li>
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/></svg>
                    Đổi size hoặc trả hàng trong 30 ngày
                </li>
            </ul>

            <div class="ship-note">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                <p><strong>Giao dự kiến 2 – 4 ngày làm việc.</strong> Đơn hàng được đóng gói cẩn thận và theo dõi trực tuyến từ lúc đặt đến khi nhận.</p>
            </div>
        </div>
    </div>

    <?php if ($related): ?>
        <section class="section">
            <div class="section-head">
                <div>
                    <h2>Có thể bạn cũng thích</h2>
                    <p>Những đôi giày khác đang được yêu thích tại BuySneak.</p>
                </div>
                <a class="link-arrow" href="<?= url('products.php?brand=' . (int) $product['brand_id']) ?>">
                    Xem tất cả <?= e($product['brand_name']) ?>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
            <div class="product-grid">
                <?php foreach ($related as $item): ?>
                    <a class="product-card" href="<?= url('product.php?id=' . (int) $item['product_id']) ?>">
                        <div class="product-media">
                            <img src="<?= e(product_image($item['image_url'])) ?>" alt="<?= e($item['product_name']) ?>" loading="lazy">
                            <?php if ((int) $item['total_stock'] <= 0): ?>
                                <span class="product-oos">Hết hàng</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <span class="product-brand"><?= e($item['brand_name']) ?></span>
                            <span class="product-name"><?= e($item['product_name']) ?></span>
                            <span class="product-colors"><?= (int) ($colorCounts[(int) $item['product_id']] ?? 0) ?> màu</span>
                            <span class="product-price"><?= money($item['price']) ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
