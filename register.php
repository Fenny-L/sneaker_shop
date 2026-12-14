<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

$next = safe_next($_GET['next'] ?? ($_POST['next'] ?? ''));

if (auth_user() !== null) {
    redirect($next !== '' ? $next : 'index.php');
}

$errors = [];
$form = [
    'full_name' => trim((string) ($_POST['full_name'] ?? '')),
    'email'     => trim((string) ($_POST['email'] ?? '')),
    'phone'     => trim((string) ($_POST['phone'] ?? '')),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['password_confirm'] ?? '');

    if (mb_strlen($form['full_name']) < 2 || mb_strlen($form['full_name']) > 100) {
        $errors['full_name'] = 'Vui lòng nhập họ tên (2 – 100 ký tự).';
    }

    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($form['email']) > 100) {
        $errors['email'] = 'Vui lòng nhập địa chỉ email hợp lệ.';
    } else {
        $check = db()->prepare('SELECT user_id FROM users WHERE email = ? LIMIT 1');
        $check->execute([$form['email']]);
        if ($check->fetch()) {
            $errors['email'] = 'Email này đã được sử dụng. Hãy đăng nhập hoặc dùng email khác.';
        }
    }

    $phoneDigits = preg_replace('/[\s.\-]/', '', $form['phone']) ?? '';
    if ($form['phone'] !== '' && !preg_match('/^0\d{9,10}$/', $phoneDigits)) {
        $errors['phone'] = 'Số điện thoại không hợp lệ (10 – 11 số, bắt đầu bằng 0).';
    }

    if (mb_strlen($password) < 6 || mb_strlen($password) > 72) {
        $errors['password'] = 'Mật khẩu cần từ 6 đến 72 ký tự.';
    }
    if ($confirm !== $password) {
        $errors['password_confirm'] = 'Mật khẩu nhập lại không khớp.';
    }

    if (!$errors) {
        try {
            $insert = db()->prepare(
                'INSERT INTO users (full_name, email, password_hash, phone, address, role, is_active)
                 VALUES (?, ?, ?, ?, NULL, "customer", 1)'
            );
            $insert->execute([
                $form['full_name'],
                $form['email'],
                password_hash($password, PASSWORD_DEFAULT),
                $form['phone'] !== '' ? $form['phone'] : null,
            ]);

            login_user([
                'user_id'   => (int) db()->lastInsertId(),
                'full_name' => $form['full_name'],
                'email'     => $form['email'],
                'phone'     => $form['phone'],
                'address'   => '',
                'role'      => 'customer',
            ]);

            flash('success', 'Tạo tài khoản thành công. Chào mừng bạn đến với BuySneak!');
            redirect($next !== '' ? $next : 'index.php');
        } catch (PDOException $e) {
            $errors['general'] = $e->getCode() === '23000'
                ? 'Email này đã được sử dụng. Vui lòng chọn email khác.'
                : 'Không thể tạo tài khoản lúc này. Vui lòng thử lại.';
        }
    }
}

$pageTitle = 'Đăng ký';
$active = '';

require __DIR__ . '/includes/header.php';
?>

<div class="auth-wrap">
    <aside class="auth-aside">
        <div>
            <span class="eyebrow">Thành viên BuySneak</span>
            <h2>Tạo tài khoản,<br>mở khóa ưu đãi.</h2>
            <p>Thành viên được theo dõi đơn hàng dễ dàng, nhận thông báo hàng mới và ưu đãi riêng trong từng mùa.</p>
        </div>
        <div class="auth-aside-media">
            <img src="<?= e(product_image('images/products/adidas-samba.jpg')) ?>" alt="Adidas Samba">
        </div>
    </aside>

    <div class="auth-card">
        <h1>Đăng ký</h1>
        <p class="lead">Chỉ mất một phút để bắt đầu mua sắm cùng BuySneak.</p>

        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-error" style="margin-bottom:18px" role="alert">
                <span class="alert-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
                </span>
                <p><?= e($errors['general']) ?></p>
            </div>
        <?php endif; ?>

        <form class="auth-form" method="post" action="<?= url('register.php' . ($next !== '' ? '?next=' . rawurlencode($next) : '')) ?>" novalidate>
            <?= csrf_field() ?>
            <?php if ($next !== ''): ?>
                <input type="hidden" name="next" value="<?= e($next) ?>">
            <?php endif; ?>

            <div class="field<?= isset($errors['full_name']) ? ' has-error' : '' ?>">
                <label for="full_name">Họ và tên</label>
                <input type="text" id="full_name" name="full_name" value="<?= e($form['full_name']) ?>" autocomplete="name" maxlength="100" required>
                <?php if (isset($errors['full_name'])): ?><span class="field-error"><?= e($errors['full_name']) ?></span><?php endif; ?>
            </div>

            <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($form['email']) ?>" autocomplete="email" maxlength="100" placeholder="ban@example.com" required>
                <?php if (isset($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
            </div>

            <div class="field<?= isset($errors['phone']) ? ' has-error' : '' ?>">
                <label for="phone">Số điện thoại <span style="text-transform:none;letter-spacing:0;font-weight:400">(không bắt buộc)</span></label>
                <input type="tel" id="phone" name="phone" value="<?= e($form['phone']) ?>" autocomplete="tel" maxlength="15" placeholder="0912345678">
                <?php if (isset($errors['phone'])): ?><span class="field-error"><?= e($errors['phone']) ?></span><?php endif; ?>
            </div>

            <div class="field<?= isset($errors['password']) ? ' has-error' : '' ?>">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Tối thiểu 6 ký tự" required>
                <?php if (isset($errors['password'])): ?><span class="field-error"><?= e($errors['password']) ?></span><?php endif; ?>
            </div>

            <div class="field<?= isset($errors['password_confirm']) ? ' has-error' : '' ?>">
                <label for="password_confirm">Nhập lại mật khẩu</label>
                <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" placeholder="Nhập lại mật khẩu" required>
                <?php if (isset($errors['password_confirm'])): ?><span class="field-error"><?= e($errors['password_confirm']) ?></span><?php endif; ?>
            </div>

            <button class="btn btn-primary btn-lg btn-block" type="submit">Tạo tài khoản</button>
        </form>

        <p class="auth-footer">
            Đã có tài khoản?
            <a href="<?= url('login.php' . ($next !== '' ? '?next=' . rawurlencode($next) : '')) ?>">Đăng nhập</a>
        </p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
