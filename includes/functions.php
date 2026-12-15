<?php
declare(strict_types=1);

/* ------------------------------------------------------------------
 * Đường dẫn gốc của ứng dụng (ví dụ: /sneakershop khi chạy trên WAMP)
 * ------------------------------------------------------------------ */
if (!defined('BASE_URL')) {
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $appRoot = realpath(dirname(__DIR__));
    $base    = '';

    if ($docRoot !== false && $appRoot !== false) {
        $docRootNorm = str_replace('\\', '/', $docRoot);
        $appRootNorm = str_replace('\\', '/', $appRoot);

        if (str_starts_with($appRootNorm, $docRootNorm)) {
            $base = substr($appRootNorm, strlen($docRootNorm));
        }
    }

    define('BASE_URL', rtrim((string) $base, '/'));
}

/* ------------------------------------------------------------------
 * Thông tin cửa hàng
 * ------------------------------------------------------------------ */
const SHOP_NAME    = 'BuySneak';
const SHOP_PHONE   = '0909 123 456';
const SHOP_EMAIL   = 'hello@buysneak.vn';
const SHOP_ADDRESS = '128 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh';

const BANK_NAME           = 'Vietcombank';
const BANK_ACCOUNT_NAME   = 'CONG TY BUYSNEAK';
const BANK_ACCOUNT_NUMBER = '0123456789';
const BANK_BRANCH         = 'Chi nhánh TP. Hồ Chí Minh';

/* ------------------------------------------------------------------
 * Tiện ích chung
 * ------------------------------------------------------------------ */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function money(mixed $amount): string
{
    return number_format((float) $amount, 0, ',', '.') . ' ₫';
}

function date_vn(?string $datetime, bool $withTime = true): string
{
    if (!$datetime) {
        return '—';
    }

    $ts = strtotime($datetime);
    if ($ts === false) {
        return '—';
    }

    return date($withTime ? 'd/m/Y · H:i' : 'd/m/Y', $ts);
}

function redirect(string $path): never
{
    if (!preg_match('#^https?://#i', $path)) {
        $alreadyBased = BASE_URL !== '' && (
            $path === BASE_URL || str_starts_with($path, BASE_URL . '/')
        );
        if (!$alreadyBased) {
            $path = BASE_URL . '/' . ltrim($path, '/');
        }
    }

    header('Location: ' . $path);
    exit;
}

function current_path(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $uri = explode('?', $uri)[0];

    if (BASE_URL !== '' && str_starts_with($uri, BASE_URL)) {
        $uri = substr($uri, strlen(BASE_URL));
    }

    return $uri === '' ? '/' : $uri;
}

/** Chỉ chấp nhận đường dẫn nội bộ, chặn open-redirect. */
function safe_next(?string $next): string
{
    $next = trim((string) $next);

    if ($next === '' || str_starts_with($next, '//') || str_contains($next, '\\')) {
        return '';
    }
    if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $next)) {
        return '';
    }
    if (preg_match('#(^|/)\.\.(/|$)#', $next)) {
        return '';
    }

    return $next;
}

function order_code(int $orderId): string
{
    return '#' . str_pad((string) $orderId, 5, '0', STR_PAD_LEFT);
}

function initials(string $name): string
{
    $words = preg_split('/\s+/u', trim($name)) ?: [];
    $last  = array_pop($words);
    $first = $words[0] ?? '';

    $value = mb_strtoupper(mb_substr($first !== '' ? $first : (string) $last, 0, 1), 'UTF-8');
    $value .= $last !== null && $first !== '' ? mb_strtoupper(mb_substr($last, 0, 1), 'UTF-8') : '';

    return $value !== '' ? $value : 'B';
}

/* ------------------------------------------------------------------
 * Flash message
 * ------------------------------------------------------------------ */
function flash(string $type, string $message): void
{
    $_SESSION['flashes'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);

    return is_array($flashes) ? $flashes : [];
}

/* ------------------------------------------------------------------
 * CSRF
 * ------------------------------------------------------------------ */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';

    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html lang="vi"><head><meta charset="utf-8"><title>Phiên làm việc hết hạn</title>'
            . '<style>body{font-family:Segoe UI,Arial,sans-serif;background:#f6f4ef;color:#141414;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0}'
            . '.box{background:#fff;border:1px solid #e5e1d8;border-radius:12px;padding:32px;max-width:460px;text-align:center}'
            . 'a{display:inline-block;margin-top:12px;background:#141414;color:#fff;text-decoration:none;padding:10px 18px;border-radius:8px}</style></head><body>'
            . '<div class="box"><h1>Phiên làm việc đã hết hạn</h1>'
            . '<p>Vui lòng quay lại và thử lại. Nếu lỗi tiếp diễn, hãy tải lại trang.</p>'
            . '<a href="' . e(url('index.php')) . '">Về trang chủ</a></div></body></html>';
        exit;
    }
}

/* ------------------------------------------------------------------
 * Xác thực người dùng
 * ------------------------------------------------------------------ */
function auth_user(): ?array
{
    $user = $_SESSION['user'] ?? null;

    return is_array($user) && isset($user['user_id']) ? $user : null;
}

function is_admin(): bool
{
    $user = auth_user();

    return $user !== null && ($user['role'] ?? '') === 'admin';
}

function login_user(array $row): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'user_id'   => (int) $row['user_id'],
        'full_name' => (string) $row['full_name'],
        'email'     => (string) $row['email'],
        'phone'     => (string) ($row['phone'] ?? ''),
        'address'   => (string) ($row['address'] ?? ''),
        'role'      => (string) $row['role'],
    ];
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool) $params['secure'], (bool) $params['httponly']);
    }
    session_destroy();
}

function require_login(): void
{
    if (auth_user() !== null) {
        return;
    }

    flash('error', 'Vui lòng đăng nhập để tiếp tục.');
    $next = current_path();
    $query = $next !== '/' ? '?next=' . rawurlencode($next) : '';
    redirect('login.php' . $query);
}

function check_password(string $input, string $hash): bool
{
    if (password_verify($input, $hash)) {
        return true;
    }

    // Tương thích với mật khẩu SHA2 có sẵn trong dữ liệu mẫu của file SQL.
    if (strlen($hash) === 64 && ctype_xdigit($hash)) {
        return hash_equals(strtolower($hash), hash('sha256', $input));
    }

    return false;
}

function is_legacy_hash(string $hash): bool
{
    return strlen($hash) === 64 && ctype_xdigit($hash);
}

/* ------------------------------------------------------------------
 * Hình ảnh sản phẩm
 * ------------------------------------------------------------------ */
function product_image(?string $path): string
{
    $path = trim((string) $path);

    if ($path === '') {
        return asset('img/placeholder.svg');
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }

    $clean = ltrim($path, '/');
    if (is_file(dirname(__DIR__) . '/' . $clean)) {
        return url($clean);
    }

    return asset('img/placeholder.svg');
}

/* ------------------------------------------------------------------
 * Giỏ hàng
 * ------------------------------------------------------------------ */
function cart_total_quantity(PDO $pdo, int $userId): int
{
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?');
    $stmt->execute([$userId]);

    return (int) $stmt->fetchColumn();
}

/* ------------------------------------------------------------------
 * Trạng thái đơn hàng
 * ------------------------------------------------------------------ */
function status_label(string $status): string
{
    return match ($status) {
        'pending'   => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'shipping'  => 'Đang giao',
        'delivered' => 'Đã giao',
        'cancelled' => 'Đã hủy',
        default     => 'Không xác định',
    };
}

function payment_label(string $method): string
{
    return match ($method) {
        'cod'           => 'Thanh toán khi nhận hàng (COD)',
        'bank_transfer' => 'Chuyển khoản ngân hàng',
        default         => 'Không xác định',
    };
}

function order_allowed_transitions(string $current): array
{
    return match ($current) {
        'pending'   => ['confirmed', 'cancelled'],
        'confirmed' => ['shipping', 'cancelled'],
        'shipping'  => ['delivered', 'cancelled'],
        default     => [],
    };
}

function order_can_be_cancelled(string $status): bool
{
    return in_array($status, ['pending', 'confirmed'], true);
}

/** Hoàn tồn kho khi hủy đơn (chỉ gọi một lần cho mỗi đơn). */
function restore_order_stock(PDO $pdo, int $orderId): void
{
    $stmt = $pdo->prepare(
        'UPDATE product_variants v
         JOIN order_items oi ON oi.variant_id = v.variant_id
         SET v.stock = v.stock + oi.quantity
         WHERE oi.order_id = ?'
    );
    $stmt->execute([$orderId]);
}

/** Đếm số dòng lịch sử hiện có của một đơn hàng. */
function order_history_count(PDO $pdo, int $orderId): int
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM order_status_history WHERE order_id = ?');
    $stmt->execute([$orderId]);

    return (int) $stmt->fetchColumn();
}

/**
 * Ghi một dòng lịch sử trạng thái.
 *
 * Database có trigger (bản cài local) sẽ tự ghi khi UPDATE orders. Trên
 * hosting không tạo được trigger (bản InfinityFree), PHP tự ghi. Hàm này
 * được gọi sau khi đổi trạng thái: nếu trigger đã ghi thì bỏ qua để không
 * bị trùng, nếu chưa có dòng mới thì tự INSERT.
 */
function record_order_history(
    PDO $pdo,
    int $orderId,
    string $status,
    string $note,
    ?int $changedBy,
    int $historyCountBefore
): void {
    if (order_history_count($pdo, $orderId) !== $historyCountBefore) {
        return;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO order_status_history (order_id, status, note, changed_by)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$orderId, $status, $note, $changedBy]);
}

/** Ghi chú của quản trị viên vào dòng lịch sử vừa được tạo. */
function append_latest_history_note(PDO $pdo, int $orderId, string $note): void
{
    if (trim($note) === '') {
        return;
    }

    $stmt = $pdo->prepare(
        'UPDATE order_status_history
         SET note = CONCAT(COALESCE(note, ""), " · ", ?)
         WHERE order_id = ?
         ORDER BY history_id DESC
         LIMIT 1'
    );
    $stmt->execute([trim($note), $orderId]);
}

/** Ghi chú do trigger sinh ra ("Chuyển trạng thái: pending -> confirmed")
 *  được hiển thị lại bằng tiếng Việt cho dễ đọc. */
function pretty_history_note(?string $note): string
{
    $note = (string) $note;
    if ($note === '') {
        return '';
    }

    $labels = [
        'pending'   => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'shipping'  => 'Đang giao',
        'delivered' => 'Đã giao',
        'cancelled' => 'Đã hủy',
    ];
    $pattern = '/^Chuyển trạng thái: (pending|confirmed|shipping|delivered|cancelled) -> (pending|confirmed|shipping|delivered|cancelled)(.*)$/u';

    if (preg_match($pattern, $note, $m)) {
        return 'Chuyển từ “' . $labels[$m[1]] . '” sang “' . $labels[$m[2]] . '”' . $m[3];
    }

    return $note;
}

/* ------------------------------------------------------------------
 * Hiển thị tùy chọn form
 * ------------------------------------------------------------------ */
function selected(mixed $a, mixed $b): string
{
    return (string) $a === (string) $b ? ' selected' : '';
}
