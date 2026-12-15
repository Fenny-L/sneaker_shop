<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

/** Số lab hiển thị trong mục "Lab Thực Hành". */
const LAB_TOTAL = 10;

/** Các phần mở rộng được xem là bài tập. */
const LAB_FILE_EXTENSIONS = ['php', 'html', 'htm'];

/** Thư mục gốc chứa bài tập của một lab (null nếu chưa có). */
function lab_root(int $lab): ?string
{
    $code = 'lab' . str_pad((string) $lab, 2, '0', STR_PAD_LEFT);
    $base = str_replace('\\', '/', __DIR__) . '/LAB_thuchanh/' . $code;

    foreach ([$base . '/' . $code, $base] as $candidate) {
        if (is_dir($candidate)) {
            return $candidate;
        }
    }

    return null;
}

/** Tên tệp index của thư mục, nếu có. */
function lab_index_file(string $dir): ?string
{
    foreach (['index.php', 'index.html', 'index.htm'] as $index) {
        $path = $dir . '/' . $index;
        if (is_file($path)) {
            return str_replace('\\', '/', $path);
        }
    }

    return null;
}

/** Thư mục có chứa ít nhất một bài tập (tệp php/html) hay không. */
function lab_has_content(string $dir, int $depth = 0): bool
{
    if ($depth > 6) {
        return false;
    }

    $names = @scandir($dir);
    if ($names === false) {
        return false;
    }

    foreach ($names as $name) {
        if ($name === '' || $name[0] === '.') {
            continue;
        }

        $path = $dir . '/' . $name;
        if (is_dir($path)) {
            if (lab_has_content($path, $depth + 1)) {
                return true;
            }
            continue;
        }

        $ext = strtolower((string) pathinfo($name, PATHINFO_EXTENSION));
        if (in_array($ext, LAB_FILE_EXTENSIONS, true)) {
            return true;
        }
    }

    return false;
}

/** Nhãn thân thiện cho một mục bài tập. */
function lab_label(string $name, bool $isDir): string
{
    $base  = $isDir ? $name : (string) pathinfo($name, PATHINFO_FILENAME);
    $lower = mb_strtolower(trim($base), 'UTF-8');

    if (preg_match('/^(?:vi_?du|example)[ _-]?0*(\d+)$/u', $lower, $m)) {
        return 'Ví dụ ' . (int) $m[1];
    }

    if (preg_match('/^(?:lab|lap)[ _-]?(.+)$/u', $lower, $m)) {
        $parts   = preg_split('/[_\-]+/u', $m[1]) ?: [];
        $numbers = [];

        while ($parts && preg_match('/^\d+[a-z]?$/u', $parts[0])) {
            $value = (string) array_shift($parts);
            $numbers[] = preg_match('/^\d+$/u', $value) ? (string) (int) $value : $value;
        }

        if ($numbers) {
            $label = 'Bài ' . implode('.', $numbers);
            if ($parts) {
                $words = array_map(static function (string $word): string {
                    $known = [
                        'nangcao' => 'Nâng cao',
                        'kiemtra' => 'Kiểm tra',
                    ];

                    return $known[strtolower($word)] ?? mb_convert_case($word, MB_CASE_TITLE, 'UTF-8');
                }, $parts);

                $label .= ' — ' . implode(' ', $words);
            }

            return $label;
        }
    }

    return mb_convert_case(str_replace(['_', '-'], ' ', $base), MB_CASE_TITLE, 'UTF-8');
}

/** Liệt kê các mục bài tập trong một thư mục. */
function lab_scan(string $dir): array
{
    $names = @scandir($dir);
    if ($names === false) {
        return [];
    }

    $items = [];
    foreach ($names as $name) {
        if ($name === '' || $name[0] === '.') {
            continue;
        }

        $path = $dir . '/' . $name;

        if (is_dir($path)) {
            // Bỏ qua thư mục rỗng, không có bài tập nào bên trong.
            if (lab_index_file($path) === null && !lab_has_content($path)) {
                continue;
            }

            $items[] = ['name' => $name, 'path' => $path, 'is_dir' => true];
            continue;
        }

        $ext = strtolower((string) pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, LAB_FILE_EXTENSIONS, true)) {
            continue;
        }

        // Các tệp dùng chung, không phải bài tập.
        if (in_array(strtolower($name), ['function.php', 'functions.php', 'config.php'], true)) {
            continue;
        }

        $items[] = ['name' => $name, 'path' => $path, 'is_dir' => false];
    }

    usort($items, static function (array $a, array $b): int {
        if ($a['is_dir'] !== $b['is_dir']) {
            return $a['is_dir'] ? -1 : 1;
        }

        return strnatcasecmp($a['name'], $b['name']);
    });

    return $items;
}

/** URL công khai của một tệp trong dự án. */
function lab_public_url(string $path): string
{
    $root = str_replace('\\', '/', __DIR__) . '/';
    $path = str_replace('\\', '/', $path);
    $rel  = str_starts_with($path, $root) ? substr($path, strlen($root)) : $path;

    $segments = array_map(
        static fn (string $segment): string => rawurlencode($segment),
        explode('/', $rel)
    );

    return url(implode('/', $segments));
}

/** URL trang danh sách của một lab hoặc thư mục con. */
function lab_dir_url(int $lab, string $dirRel = ''): string
{
    $query = 'lab=' . $lab;
    if ($dirRel !== '') {
        $query .= '&dir=' . rawurlencode($dirRel);
    }

    return url('labs.php?' . $query);
}

$lab = filter_input(INPUT_GET, 'lab', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => LAB_TOTAL],
]);
$lab = $lab === false || $lab === null ? 0 : (int) $lab;

$dirParam = trim((string) ($_GET['dir'] ?? ''), "/\\ \t\n\r\0\x0B");

$root    = null;
$current = null;
$dirRel  = '';
$items   = [];

if ($lab > 0) {
    $root = lab_root($lab);

    if ($root !== null) {
        $current = $root;

        if ($dirParam !== '') {
            $rootReal  = realpath($root);
            $candidate = realpath($root . '/' . $dirParam);

            if ($rootReal !== false && $candidate !== false) {
                $rootReal  = str_replace('\\', '/', $rootReal);
                $candidate = str_replace('\\', '/', $candidate);

                if ($candidate !== $rootReal
                    && str_starts_with($candidate . '/', $rootReal . '/')
                    && is_dir($candidate)
                ) {
                    $current = $candidate;
                    $dirRel  = trim(substr($candidate, strlen($rootReal)), '/');
                }
            }
        }

        $items = lab_scan($current);
    }
}

$dirLabel = $dirRel !== '' ? lab_label(basename($dirRel), true) : '';

if ($lab === 0) {
    $pageTitle = 'Lab thực hành';
} elseif ($dirLabel !== '') {
    $pageTitle = $dirLabel . ' — Lab ' . $lab;
} else {
    $pageTitle = 'Lab ' . $lab;
}

$active    = 'labs';
$activeLab = $lab;

require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-head">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Trang chủ</a>
            <span class="sep" aria-hidden="true">/</span>
            <?php if ($lab > 0): ?>
                <a href="<?= url('labs.php') ?>">Lab thực hành</a>
                <span class="sep" aria-hidden="true">/</span>
                <?php if ($dirRel !== ''): ?>
                    <a href="<?= e(lab_dir_url($lab)) ?>">Lab <?= $lab ?></a>
                    <span class="sep" aria-hidden="true">/</span>
                    <span class="current"><?= e($dirLabel) ?></span>
                <?php else: ?>
                    <span class="current">Lab <?= $lab ?></span>
                <?php endif; ?>
            <?php else: ?>
                <span class="current">Lab thực hành</span>
            <?php endif; ?>
        </nav>

        <?php if ($lab === 0): ?>
            <h1>Lab thực hành</h1>
            <p>Tổng hợp bài tập thực hành môn Lập trình Web.</p>
        <?php elseif ($dirLabel !== ''): ?>
            <h1><?= e($dirLabel) ?></h1>
            <p>Bài tập trong thư mục “<?= e($dirLabel) ?>” của Lab <?= $lab ?>.</p>
        <?php else: ?>
            <h1>Lab <?= $lab ?></h1>
            <p>Danh sách bài tập thực hành của Lab <?= $lab ?>.</p>
        <?php endif; ?>
    </div>

    <?php if ($lab === 0): ?>
        <div class="lab-panel">
            <h2>Bài tập:</h2>
            <p class="lab-sub">Chọn một lab để xem danh sách bài tập.</p>
            <ul class="lab-list">
                <?php for ($index = 1; $index <= LAB_TOTAL; $index++): ?>
                    <?php $exists = lab_root($index) !== null; ?>
                    <li>
                        <a href="<?= e(lab_dir_url($index)) ?>">
                            <span>Lab <?= $index ?></span>
                            <span class="lab-kind"><?= $exists ? 'Xem bài tập' : 'Đang cập nhật' ?></span>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </div>
    <?php elseif ($root === null): ?>
        <div class="lab-empty">
            <strong>Lab <?= $lab ?> chưa có bài tập</strong>
            <p>Bài thực hành của lab này sẽ được cập nhật trong thời gian tới.</p>
        </div>
    <?php elseif (!$items): ?>
        <div class="lab-panel">
            <h2>Bài tập:</h2>
            <p class="lab-sub">Thư mục này chưa có bài tập.</p>
        </div>
    <?php else: ?>
        <div class="lab-panel">
            <?php if ($dirRel !== ''): ?>
                <a class="lab-back" href="<?= e(lab_dir_url($lab, dirname($dirRel) === '.' ? '' : dirname($dirRel))) ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    Quay lại
                </a>
            <?php endif; ?>

            <h2>Bài tập:</h2>
            <p class="lab-sub"><?= count($items) ?> mục</p>

            <ul class="lab-list">
                <?php foreach ($items as $item): ?>
                    <?php
                    if ($item['is_dir']) {
                        $indexFile = lab_index_file($item['path']);

                        if ($indexFile !== null) {
                            $href = lab_public_url($indexFile);
                            $kind = 'Trang';
                        } else {
                            $rel  = trim(substr(str_replace('\\', '/', $item['path']), strlen($root)), '/');
                            $href = lab_dir_url($lab, $rel);
                            $kind = 'Thư mục';
                        }
                    } else {
                        $href = lab_public_url($item['path']);
                        $kind = strtoupper((string) pathinfo($item['name'], PATHINFO_EXTENSION));
                    }
                    ?>
                    <li>
                        <a href="<?= e($href) ?>">
                            <span><?= e(lab_label($item['name'], $item['is_dir'])) ?></span>
                            <span class="lab-kind"><?= e($kind) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
