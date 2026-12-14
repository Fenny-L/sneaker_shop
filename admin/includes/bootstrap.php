<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/init.php';

require_login();

if (!is_admin()) {
    flash('error', 'Bạn không có quyền truy cập trang quản trị.');
    redirect('index.php');
}

$admin = auth_user();
$adminId = (int) $admin['user_id'];
