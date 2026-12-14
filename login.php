<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

$next = safe_next($_GET['next'] ?? ($_POST['next'] ?? ''));

if (auth_user() !== null) {
    if ($next !== '') {
        redirect($next);
    }
    redirect(is_admin() ? 'admin/index.php' : 'index.php');
}

$errors = [];
$email = trim((string) ($_POST['email'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $password = (string) ($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Vui lòng nhập địa chỉ email hợp lệ.';
    }
    if ($password === '') {
        $errors['password'] = 'Vui lòng nhập mật khẩu.';
    }

    if (!$errors) {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if (!$row || !(int) $row['is_active'] || !check_password($password, (string) $row['password_hash'])) {
            $errors['general'] = 'Email hoặc mật khẩu không đúng. Vui lòng thử lại.';
        } else {
            if (is_legacy_hash((string) $row['password_hash'])) {
                $rehash = db()->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?');
                $rehash->execute([password_hash($password, PASSWORD_DEFAULT), (int) $row['user_id']]);
            }

            login_user($row);
            flash('success', 'Chào mừng trở lại, ' . $row['full_name'] . '.');

            if ($next !== '') {
                redirect($next);
            }
            redirect($row['role'] === 'admin' ? 'admin/index.php' : 'index.php');
        }
    }
}

$pageTitle = 'Đăng nhập';
$active = '';

require __DIR__ . '/includes/header.php';
?>

<div class="auth-wrap">
    <aside class="auth-aside">
        <div>
            <span class="eyebrow">Tài khoản BuySneak</span>
            <h2>Đôi giày đúng gu,<br>giao tận cửa.</h2>
            <p>Đăng nhập để lưu giỏ hàng, theo dõi đơn hàng và nhận ưu đãi dành riêng cho thành viên.</p>
        </div>
        <div class="auth-aside-media">
            <img src="<?= e(product_image('images/products/nike-air-force-1.jpg')) ?>" alt="Nike Air Force 1 màu trắng">
        </div>
    </aside>

    <div class="auth-card">
        <h1>Đăng nhập</h1>
        <p class="lead">Chào mừng bạn quay lại. Nhập thông tin tài khoản để tiếp tục.</p>

        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-error" style="margin-bottom:18px" role="alert">
                <span class="alert-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
                </span>
                <p><?= e($errors['general']) ?></p>
            </div>
        <?php endif; ?>

        <form class="auth-form" method="post" action="<?= url('login.php' . ($next !== '' ? '?next=' . rawurlencode($next) : '')) ?>" novalidate>
            <?= csrf_field() ?>
            <?php if ($next !== ''): ?>
                <input type="hidden" name="next" value="<?= e($next) ?>">
            <?php endif; ?>

            <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" placeholder="ban@example.com" required>
                <?php if (isset($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
            </div>

            <div class="field<?= isset($errors['password']) ? ' has-error' : '' ?>">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" autocomplete="current-password" placeholder="Nhập mật khẩu" required>
                <?php if (isset($errors['password'])): ?><span class="field-error"><?= e($errors['password']) ?></span><?php endif; ?>
            </div>

            <button class="btn btn-primary btn-lg btn-block" type="submit">Đăng nhập</button>
        </form>

        <p class="auth-footer">
            Chưa có tài khoản?
            <a href="<?= url('register.php' . ($next !== '' ? '?next=' . rawurlencode($next) : '')) ?>">Đăng ký ngay</a>
        </p>

        <div class="demo-box">
            <strong>Tài khoản demo</strong><br>
            Quản trị: <code>admin@sneaker.vn</code> / <code>admin123</code><br>
            Khách hàng: <code>an@gmail.com</code> / <code>123456</code>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
