<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

$pdo = db();

$brands = $pdo->query('SELECT brand_id, brand_name FROM brands ORDER BY brand_id')->fetchAll();
$products = $pdo->query(
    'SELECT p.product_id, p.product_name, b.brand_name, p.price, p.image_url,
            COALESCE(SUM(v.stock), 0) AS total_stock
     FROM products p
     JOIN brands b ON b.brand_id = p.brand_id
     LEFT JOIN product_variants v ON v.product_id = p.product_id
     WHERE p.is_active = 1
     GROUP BY p.product_id, p.product_name, b.brand_name, p.price, p.image_url
     ORDER BY p.product_id ASC
     LIMIT 8'
)->fetchAll();

$colorCounts = [];
foreach ($pdo->query('SELECT product_id, COUNT(DISTINCT color) AS colors FROM product_variants GROUP BY product_id') as $row) {
    $colorCounts[(int) $row['product_id']] = (int) $row['colors'];
}

$hero = $pdo->query(
    "SELECT p.product_id, p.product_name, p.price, p.image_url
     FROM products p WHERE p.product_id = 1 AND p.is_active = 1"
)->fetch() ?: null;

$promo = $pdo->query(
    "SELECT p.product_id, p.product_name, p.price, p.image_url
     FROM products p WHERE p.product_id = 3 AND p.is_active = 1"
)->fetch() ?: null;

$brandCount = count($brands);
$productCount = (int) $pdo->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn();

$pageTitle = 'Trang chủ';
$active = 'home';

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-inner">
        <div class="hero-copy">
            <span class="eyebrow">Bộ sưu tập Thu · 2026</span>
            <h1>Đôi giày đúng gu.<br>Bước đi <em>đúng chất.</em></h1>
            <p class="hero-lead">
                Sneaker chính hãng từ Nike, Adidas, Converse, Vans, New Balance và Puma.
                Chọn đúng size — đúng màu, giao nhanh toàn quốc, đổi trả trong 30 ngày.
            </p>
            <div class="hero-actions">
                <a class="btn btn-primary btn-lg" href="<?= url('products.php') ?>">
                    Mua sắm ngay
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a class="btn btn-outline btn-lg" href="<?= url('products.php?brand=1') ?>">Xem Nike</a>
            </div>
            <div class="hero-meta">
                <div>
                    <strong><?= $brandCount ?></strong>
                    <span>Thương hiệu chính hãng</span>
                </div>
                <div>
                    <strong><?= $productCount ?>+</strong>
                    <span>Mẫu giày đang bán</span>
                </div>
                <div>
                    <strong>30 ngày</strong>
                    <span>Đổi trả miễn phí</span>
                </div>
            </div>
        </div>

        <?php if ($hero !== null): ?>
            <div class="hero-visual">
                <a class="hero-card" href="<?= url('product.php?id=' . (int) $hero['product_id']) ?>" aria-label="Xem <?= e($hero['product_name']) ?>">
                    <img src="<?= e(product_image($hero['image_url'])) ?>" alt="<?= e($hero['product_name']) ?>" fetchpriority="high">
                    <span class="hero-tag">Best seller · Air Force 1</span>
                    <span class="hero-price">
                        <small><?= e($hero['product_name']) ?></small>
                        <strong><?= money($hero['price']) ?></strong>
                    </span>
                </a>
                <span class="hero-badge" aria-hidden="true">
                    <span>Miễn phí</span>
                    <strong>Ship</strong>
                    <span>toàn quốc</span>
                </span>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="brand-strip" id="thuong-hieu">
    <div class="container brand-strip-inner">
        <span class="brand-strip-label">Thương hiệu</span>
        <div class="brand-links">
            <?php foreach ($brands as $brand): ?>
                <a class="brand-link" href="<?= url('products.php?brand=' . (int) $brand['brand_id']) ?>"><?= e($brand['brand_name']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="container">
    <section class="section">
        <div class="section-head">
            <div>
                <h2>Sản phẩm nổi bật</h2>
                <p>Những đôi giày được chọn nhiều nhất tại BuySneak.</p>
            </div>
            <a class="link-arrow" href="<?= url('products.php') ?>">
                Xem tất cả
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>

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
    </section>

    <?php if ($promo !== null): ?>
        <section class="section">
            <div class="promo">
                <div class="promo-copy">
                    <span class="eyebrow">Icon của mọi hành trình</span>
                    <h2>Air Max 90 —<br>biểu tượng không tuổi.</h2>
                    <p>Đệm Air lộ rõ ở gót, dáng giày mạnh mẽ và cảm giác êm ái suốt ngày dài. Một đôi cho cả tuần làm việc lẫn cuối tuần dạo phố.</p>
                    <a class="btn btn-light" href="<?= url('product.php?id=' . (int) $promo['product_id']) ?>">
                        Khám phá Air Max
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
                <div class="promo-media">
                    <img src="<?= e(product_image($promo['image_url'])) ?>" alt="<?= e($promo['product_name']) ?>" loading="lazy">
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="section" id="chinh-sach">
        <div class="section-head">
            <div>
                <h2>Mua sắm an tâm</h2>
                <p>Mọi thứ bạn cần để yên tâm chọn đôi giày tiếp theo.</p>
            </div>
        </div>
        <div class="perks">
            <div class="perk">
                <span class="perk-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v10H3z"/><path d="M14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="1.6"/><circle cx="17.5" cy="18" r="1.6"/></svg>
                </span>
                <div>
                    <h3>Giao hàng toàn quốc</h3>
                    <p>Miễn phí ship, nhận hàng trong 2 – 4 ngày làm việc.</p>
                </div>
            </div>
            <div class="perk">
                <span class="perk-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/></svg>
                </span>
                <div>
                    <h3>Đổi trả 30 ngày</h3>
                    <p>Thoải mái thử tại nhà, đổi size hoặc trả hàng dễ dàng.</p>
                </div>
            </div>
            <div class="perk">
                <span class="perk-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4.5 6v6c0 4.5 3.1 7.7 7.5 9 4.4-1.3 7.5-4.5 7.5-9V6L12 3Z"/><path d="m9 12 2 2 4-4"/></svg>
                </span>
                <div>
                    <h3>Chính hãng 100%</h3>
                    <p>Mỗi đôi đều có tem, hộp và hoá đơn đầy đủ.</p>
                </div>
            </div>
            <div class="perk">
                <span class="perk-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/><path d="M8 9h8"/><path d="M8 13h5"/></svg>
                </span>
                <div>
                    <h3>Tư vấn chọn size</h3>
                    <p>Hỗ trợ 9:00 – 21:00 mỗi ngày, kể cả cuối tuần.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
