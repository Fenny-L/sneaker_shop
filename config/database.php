<?php
declare(strict_types=1);

/*
 * Cấu hình kết nối MySQL (WAMP mặc định: root, không mật khẩu).
 * Đổi thông tin dưới đây nếu máy bạn dùng tài khoản khác.
 */
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'sneaker_shop';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html lang="vi"><head><meta charset="utf-8"><title>Không kết nối được cơ sở dữ liệu</title>'
            . '<style>body{font-family:Segoe UI,Arial,sans-serif;background:#f6f4ef;color:#141414;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0}'
            . '.box{background:#fff;border:1px solid #e5e1d8;border-radius:12px;padding:32px;max-width:520px;line-height:1.6}'
            . 'h1{font-size:20px;margin:0 0 12px}code{background:#f2efe9;padding:2px 6px;border-radius:4px}</style></head><body><div class="box">'
            . '<h1>Không kết nối được cơ sở dữ liệu</h1>'
            . '<p>Hãy kiểm tra MySQL đang chạy trong WAMP, sau đó nhập file <code>sneaker_shop.sql</code> vào MySQL.</p>'
            . '<p>Thông tin kết nối hiện tại: <code>' . htmlspecialchars(DB_USER, ENT_QUOTES, 'UTF-8')
            . '@' . htmlspecialchars(DB_HOST, ENT_QUOTES, 'UTF-8') . '/' . htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8') . '</code></p>'
            . '<p>Nếu tài khoản MySQL của bạn có mật khẩu, cập nhật lại trong <code>config/database.php</code>.</p>'
            . '</div></body></html>';
        exit;
    }

    return $pdo;
}
