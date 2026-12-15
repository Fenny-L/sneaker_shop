<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Trang chủ';
$active = $active ?? '';
$activeLab = $activeLab ?? 0;
$bodyClass = $bodyClass ?? '';
$user = auth_user();
$cartQty = 0;

if ($user !== null) {
    try {
        $cartQty = cart_total_quantity(db(), (int) $user['user_id']);
    } catch (Throwable) {
        $cartQty = 0;
    }
}

$flashes = take_flashes();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — BuySneak</title>
    <meta name="description" content="BuySneak — giày sneaker chính hãng từ Nike, Adidas, Converse, Vans, New Balance và Puma. Giao hàng toàn quốc, đổi trả trong 30 ngày.">
    <link rel="icon" type="image/svg+xml" href="<?= asset('img/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <script src="<?= asset('js/main.js') ?>" defer></script>
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip-link" href="#main">Bỏ qua tới nội dung</a>

<div class="announcement">
    <div class="container announcement-inner">
        <span>Thực Hành Lập Trình Web</span>
        <span class="dot-sep" aria-hidden="true"></span>
        <span>Trần Nhật Ly</span>
        <span class="dot-sep" aria-hidden="true"></span>
        <span>DH52301111</span>
    </div>
</div>

<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= url('index.php') ?>" aria-label="BuySneak — trang chủ">
            BuySneak<span class="logo-dot" aria-hidden="true"></span>
        </a>

        <nav class="site-nav" id="siteNav" aria-label="Điều hướng chính">
            <a class="<?= $active === 'home' ? 'is-active' : '' ?>" href="<?= url('index.php') ?>">Trang chủ</a>
            <a class="<?= $active === 'shop' ? 'is-active' : '' ?>" href="<?= url('products.php') ?>">Sản phẩm</a>
            <a class="<?= $active === 'orders' ? 'is-active' : '' ?>" href="<?= url('orders.php') ?>">Đơn hàng</a>

            <details class="nav-menu">
                <summary class="<?= $active === 'labs' ? 'is-active' : '' ?>">
                    Lab Thực Hành
                    <svg class="chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </summary>
                <div class="nav-dropdown">
                    <?php for ($labIndex = 1; $labIndex <= 10; $labIndex++): ?>
                        <a class="<?= (int) $activeLab === $labIndex ? 'is-active' : '' ?>" href="<?= url('labs.php?lab=' . $labIndex) ?>">Lab <?= $labIndex ?></a>
                    <?php endfor; ?>
                </div>
            </details>
        </nav>

        <div class="header-actions">
            <a class="icon-btn cart-link" href="<?= url('cart.php') ?>" aria-label="Giỏ hàng<?= $cartQty > 0 ? ', ' . $cartQty . ' sản phẩm' : '' ?>">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                <?php if ($cartQty > 0): ?>
                    <span class="cart-badge"><?= $cartQty > 99 ? '99+' : (int) $cartQty ?></span>
                <?php endif; ?>
            </a>

            <?php if ($user !== null): ?>
                <details class="user-menu">
                    <summary class="user-chip" aria-label="Tài khoản của <?= e($user['full_name']) ?>">
                        <span class="avatar"><?= e(initials($user['full_name'])) ?></span>
                        <span class="user-name"><?= e($user['full_name']) ?></span>
                        <svg class="chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="user-dropdown">
                        <div class="user-dropdown-head">
                            <strong><?= e($user['full_name']) ?></strong>
                            <small><?= e($user['email']) ?></small>
                        </div>
                        <a href="<?= url('orders.php') ?>">Đơn hàng của tôi</a>
                        <?php if (is_admin()): ?>
                            <a href="<?= url('admin/index.php') ?>">Trang quản trị</a>
                        <?php endif; ?>
                        <a class="danger" href="<?= url('logout.php') ?>">Đăng xuất</a>
                    </div>
                </details>
            <?php else: ?>
                <a class="btn btn-ghost btn-sm header-login" href="<?= url('login.php') ?>">Đăng nhập</a>
                <a class="btn btn-primary btn-sm header-register" href="<?= url('register.php') ?>">Đăng ký</a>
            <?php endif; ?>

            <button class="nav-toggle" type="button" data-nav-toggle aria-label="Mở menu" aria-expanded="false" aria-controls="siteNav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main id="main">
    <?php if ($flashes): ?>
        <div class="container flash-stack">
            <?php foreach ($flashes as $flash): ?>
                <?php
                $type = in_array($flash['type'] ?? '', ['success', 'error', 'info'], true) ? $flash['type'] : 'info';
                ?>
                <div class="alert alert-<?= e($type) ?>" role="status">
                    <span class="alert-icon" aria-hidden="true">
                        <?php if ($type === 'success'): ?>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        <?php elseif ($type === 'error'): ?>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
                        <?php else: ?>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 11v5"/><path d="M12 7.5h.01"/></svg>
                        <?php endif; ?>
                    </span>
                    <p><?= e($flash['message'] ?? '') ?></p>
                    <button class="alert-close" type="button" aria-label="Đóng thông báo">&times;</button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
