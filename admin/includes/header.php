<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Quản trị';
$adminActive = $adminActive ?? '';
$flashes = take_flashes();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — BuySneak Admin</title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('img/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <script src="<?= asset('js/main.js') ?>" defer></script>
</head>
<body class="admin-body">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a class="logo" href="<?= url('admin/index.php') ?>" aria-label="BuySneak quản trị">
            BuySneak<span class="logo-dot" aria-hidden="true"></span>
        </a>

        <nav class="admin-nav" aria-label="Điều hướng quản trị">
            <a class="<?= $adminActive === 'dashboard' ? 'is-active' : '' ?>" href="<?= url('admin/index.php') ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                Tổng quan
            </a>
            <a class="<?= $adminActive === 'products' ? 'is-active' : '' ?>" href="<?= url('admin/products.php') ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 8-9-5-9 5v8l9 5 9-5Z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v8"/></svg>
                Sản phẩm
            </a>
            <a class="<?= $adminActive === 'orders' ? 'is-active' : '' ?>" href="<?= url('admin/orders.php') ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2h12l2 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Z"/><path d="M4 7h16"/><path d="M9 12h6"/><path d="M9 16h4"/></svg>
                Đơn hàng
            </a>
        </nav>

        <div class="admin-sidebar-foot">
            <div style="margin-bottom:6px">
                <strong style="color:#fff"><?= e($admin['full_name']) ?></strong><br>
                <?= e($admin['email']) ?>
            </div>
            <a href="<?= url('index.php') ?>">Xem cửa hàng</a>
            <span aria-hidden="true"> · </span>
            <a href="<?= url('logout.php') ?>">Đăng xuất</a>
        </div>
    </aside>

    <main class="admin-main">
        <?php if ($flashes): ?>
            <div class="flash-stack" style="margin: 0 0 18px">
                <?php foreach ($flashes as $flash): ?>
                    <?php $type = in_array($flash['type'] ?? '', ['success', 'error', 'info'], true) ? $flash['type'] : 'info'; ?>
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
