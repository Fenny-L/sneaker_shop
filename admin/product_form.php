<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pdo = db();

$brands = $pdo->query('SELECT brand_id, brand_name FROM brands ORDER BY brand_name ASC')->fetchAll();
$brandIds = array_map(static fn (array $b): int => (int) $b['brand_id'], $brands);

$productId = (int) ($_POST['product_id'] ?? $_GET['id'] ?? 0);
$isEdit = $productId > 0;

$product = null;
$existingVariants = [];
if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE product_id = ?');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        flash('error', 'Không tìm thấy sản phẩm cần chỉnh sửa.');
        redirect('admin/products.php');
    }

    $vStmt = $pdo->prepare('SELECT * FROM product_variants WHERE product_id = ? ORDER BY color ASC, size ASC');
    $vStmt->execute([$productId]);
    $existingVariants = $vStmt->fetchAll();
}

$existingMap = [];
foreach ($existingVariants as $variant) {
    $existingMap[(int) $variant['variant_id']] = $variant;
}

$errors = [];
$variantErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $form = [
        'product_name' => trim((string) ($_POST['product_name'] ?? '')),
        'brand_id'     => (int) ($_POST['brand_id'] ?? 0),
        'price'        => trim((string) ($_POST['price'] ?? '')),
        'image_url'    => trim((string) ($_POST['image_url'] ?? '')),
        'description'  => trim((string) ($_POST['description'] ?? '')),
        'is_active'    => isset($_POST['is_active']) ? 1 : 0,
    ];

    if (mb_strlen($form['product_name']) < 2 || mb_strlen($form['product_name']) > 150) {
        $errors['product_name'] = 'Tên sản phẩm cần từ 2 đến 150 ký tự.';
    }
    if (!in_array($form['brand_id'], $brandIds, true)) {
        $errors['brand_id'] = 'Vui lòng chọn thương hiệu.';
    }
    if (!is_numeric($form['price']) || (float) $form['price'] < 0 || (float) $form['price'] > 999999999999) {
        $errors['price'] = 'Giá bán không hợp lệ.';
    }
    if (mb_strlen($form['image_url']) > 255) {
        $errors['image_url'] = 'Đường dẫn ảnh tối đa 255 ký tự.';
    }
    if (mb_strlen($form['description']) > 10000) {
        $errors['description'] = 'Mô tả tối đa 10.000 ký tự.';
    }

    $postedIds    = $_POST['variant_id'] ?? [];
    $postedColors = $_POST['color'] ?? [];
    $postedSizes  = $_POST['size'] ?? [];
    $postedStocks = $_POST['stock'] ?? [];

    $variantInputs = [];
    $normalized = [];
    $seen = [];

    if (is_array($postedIds)) {
        foreach ($postedIds as $idx => $rawId) {
            $vid = (int) $rawId;
            $color = trim((string) ($postedColors[$idx] ?? ''));
            $sizeRaw = trim((string) ($postedSizes[$idx] ?? ''));
            $stockRaw = trim((string) ($postedStocks[$idx] ?? ''));

            if ($vid === 0 && $color === '' && $sizeRaw === '' && $stockRaw === '') {
                continue;
            }

            $variantInputs[$idx] = [
                'variant_id' => $vid,
                'color'      => $color,
                'size'       => $sizeRaw,
                'stock'      => $stockRaw,
            ];

            $rowError = [];

            if ($color === '' || mb_strlen($color) > 30) {
                $rowError['color'] = 'Màu từ 1 đến 30 ký tự.';
            }

            $size = filter_var($sizeRaw, FILTER_VALIDATE_INT);
            if ($size === false || $size < 30 || $size > 50) {
                $rowError['size'] = 'Size từ 30 đến 50.';
            }

            $stock = $stockRaw === '' ? 0 : filter_var($stockRaw, FILTER_VALIDATE_INT);
            if ($stock === false || $stock < 0 || $stock > 9999) {
                $rowError['stock'] = 'Tồn kho từ 0 đến 9999.';
            }

            if ($vid > 0 && !isset($existingMap[$vid])) {
                $rowError['color'] = 'Phân loại không hợp lệ.';
            }

            if (!$rowError) {
                $key = mb_strtolower($color) . '|' . (int) $size;
                if (isset($seen[$key])) {
                    $rowError['color'] = 'Màu & size này bị trùng.';
                } else {
                    $seen[$key] = true;
                }
            }

            if ($rowError) {
                $variantErrors[$idx] = $rowError;
            } else {
                $normalized[$idx] = [
                    'variant_id' => $vid,
                    'color'      => $color,
                    'size'       => (int) $size,
                    'stock'      => (int) $stock,
                ];
            }
        }
    }

    if (!$variantInputs) {
        $errors['variants'] = 'Sản phẩm cần ít nhất một phân loại (màu sắc & size).';
    } elseif ($variantErrors) {
        $errors['variants'] = 'Vui lòng kiểm tra lại các phân loại được đánh dấu bên dưới.';
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            if ($isEdit) {
                $update = $pdo->prepare(
                    'UPDATE products
                     SET product_name = ?, brand_id = ?, price = ?, image_url = ?, description = ?, is_active = ?
                     WHERE product_id = ?'
                );
                $update->execute([
                    $form['product_name'],
                    $form['brand_id'],
                    (float) $form['price'],
                    $form['image_url'] !== '' ? $form['image_url'] : null,
                    $form['description'] !== '' ? $form['description'] : null,
                    $form['is_active'],
                    $productId,
                ]);
            } else {
                $insert = $pdo->prepare(
                    'INSERT INTO products (product_name, brand_id, price, image_url, description, is_active)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $insert->execute([
                    $form['product_name'],
                    $form['brand_id'],
                    (float) $form['price'],
                    $form['image_url'] !== '' ? $form['image_url'] : null,
                    $form['description'] !== '' ? $form['description'] : null,
                    $form['is_active'],
                ]);
                $productId = (int) $pdo->lastInsertId();
            }

            $postedVariantIds = array_map(static fn (array $v): int => $v['variant_id'], $normalized);
            $keptReferenced = 0;

            foreach ($existingMap as $variantId => $variant) {
                if (in_array($variantId, $postedVariantIds, true)) {
                    continue;
                }

                try {
                    $delete = $pdo->prepare('DELETE FROM product_variants WHERE variant_id = ? AND product_id = ?');
                    $delete->execute([$variantId, $productId]);
                } catch (PDOException $e) {
                    if ($e->getCode() === '23000') {
                        $keep = $pdo->prepare('UPDATE product_variants SET stock = 0 WHERE variant_id = ? AND product_id = ?');
                        $keep->execute([$variantId, $productId]);
                        $keptReferenced++;
                    } else {
                        throw $e;
                    }
                }
            }

            $updateVariant = $pdo->prepare(
                'UPDATE product_variants SET color = ?, size = ?, stock = ? WHERE variant_id = ? AND product_id = ?'
            );
            $insertVariant = $pdo->prepare(
                'INSERT INTO product_variants (product_id, color, size, stock) VALUES (?, ?, ?, ?)'
            );

            foreach ($normalized as $variant) {
                if ($variant['variant_id'] > 0) {
                    $updateVariant->execute([
                        $variant['color'],
                        $variant['size'],
                        $variant['stock'],
                        $variant['variant_id'],
                        $productId,
                    ]);
                } else {
                    $insertVariant->execute([$productId, $variant['color'], $variant['size'], $variant['stock']]);
                }
            }

            $pdo->commit();

            $message = $isEdit ? 'Đã cập nhật sản phẩm.' : 'Đã thêm sản phẩm mới.';
            flash('success', $message . ' “' . $form['product_name'] . '”.');

            if ($keptReferenced > 0) {
                flash('info', $keptReferenced . ' phân loại đã nằm trong đơn hàng cũ nên được giữ lại với tồn kho 0 thay vì xóa.');
            }

            redirect('admin/products.php');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors['general'] = $e->getCode() === '23000'
                ? 'Màu sắc và size bị trùng với phân loại khác. Vui lòng kiểm tra lại.'
                : 'Không thể lưu sản phẩm. Vui lòng thử lại.';
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors['general'] = 'Không thể lưu sản phẩm. Vui lòng thử lại.';
        }
    }

    if ($variantInputs) {
        $variantRows = $variantInputs;
    } else {
        $variantRows = [['variant_id' => 0, 'color' => '', 'size' => '', 'stock' => '']];
    }
} else {
    if ($isEdit) {
        $form = [
            'product_name' => $product['product_name'],
            'brand_id'     => (int) $product['brand_id'],
            'price'        => $product['price'],
            'image_url'    => (string) ($product['image_url'] ?? ''),
            'description'  => (string) ($product['description'] ?? ''),
            'is_active'    => (int) $product['is_active'],
        ];
        $variantRows = $existingVariants;
    } else {
        $form = [
            'product_name' => '',
            'brand_id'     => $brandIds[0] ?? 0,
            'price'        => '',
            'image_url'    => '',
            'description'  => '',
            'is_active'    => 1,
        ];
        $variantRows = [['variant_id' => 0, 'color' => '', 'size' => '', 'stock' => '']];
    }
}

$nextVariantIndex = 0;
foreach (array_keys($variantRows) as $key) {
    $nextVariantIndex = max($nextVariantIndex, (int) $key + 1);
}

$previewSource = (string) $form['image_url'];

$pageTitle = $isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm';
$adminActive = 'products';

require __DIR__ . '/includes/header.php';
?>

<div class="admin-topbar">
    <div>
        <h1><?= $isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h1>
        <p class="sub"><?= $isEdit ? 'Cập nhật thông tin, giá bán và tồn kho cho sản phẩm.' : 'Tạo sản phẩm mới cùng các phân loại màu sắc và size.' ?></p>
    </div>
    <div class="admin-topbar-actions">
        <?php if ($isEdit): ?>
            <a class="btn btn-outline btn-sm" href="<?= url('product.php?id=' . $productId) ?>" target="_blank" rel="noopener">Xem trên cửa hàng</a>
        <?php endif; ?>
        <a class="btn btn-ghost btn-sm" href="<?= url('admin/products.php') ?>">← Danh sách</a>
    </div>
</div>

<?php if (isset($errors['general'])): ?>
    <div class="alert alert-error" style="margin-bottom:18px" role="alert">
        <span class="alert-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
        </span>
        <p><?= e($errors['general']) ?></p>
    </div>
<?php endif; ?>

<form class="form-layout" method="post" action="<?= url('admin/product_form.php' . ($isEdit ? '?id=' . $productId : '')) ?>" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="product_id" value="<?= $productId ?>">

    <div>
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Thông tin sản phẩm</h2>
                    <p>Tên, thương hiệu, giá và mô tả hiển thị trên cửa hàng.</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="field full<?= isset($errors['product_name']) ? ' has-error' : '' ?>">
                    <label for="product_name">Tên sản phẩm</label>
                    <input type="text" id="product_name" name="product_name" value="<?= e($form['product_name']) ?>" maxlength="150" placeholder="Ví dụ: Nike Air Force 1 '07" required>
                    <?php if (isset($errors['product_name'])): ?><span class="field-error"><?= e($errors['product_name']) ?></span><?php endif; ?>
                </div>

                <div class="field<?= isset($errors['brand_id']) ? ' has-error' : '' ?>">
                    <label for="brand_id">Thương hiệu</label>
                    <select id="brand_id" name="brand_id" required>
                        <option value="">— Chọn thương hiệu —</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= (int) $brand['brand_id'] ?>"<?= selected($form['brand_id'], $brand['brand_id']) ?>><?= e($brand['brand_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['brand_id'])): ?><span class="field-error"><?= e($errors['brand_id']) ?></span><?php endif; ?>
                </div>

                <div class="field<?= isset($errors['price']) ? ' has-error' : '' ?>">
                    <label for="price">Giá bán (VNĐ)</label>
                    <input type="number" id="price" name="price" value="<?= e((string) $form['price']) ?>" min="0" step="1000" placeholder="3290000" required>
                    <?php if (isset($errors['price'])): ?><span class="field-error"><?= e($errors['price']) ?></span><?php endif; ?>
                </div>

                <div class="field full<?= isset($errors['description']) ? ' has-error' : '' ?>">
                    <label for="description">Mô tả sản phẩm</label>
                    <textarea id="description" name="description" rows="7" maxlength="10000" placeholder="Chất liệu, form dáng, cảm giác khi mang..."><?= e($form['description']) ?></textarea>
                    <?php if (isset($errors['description'])): ?><span class="field-error"><?= e($errors['description']) ?></span><?php endif; ?>
                    <span class="field-hint">Hiển thị ở phần mô tả trong trang chi tiết sản phẩm.</span>
                </div>
            </div>
        </div>

        <div class="panel" data-variant-editor data-next-index="<?= $nextVariantIndex ?>">
            <div class="panel-head">
                <div>
                    <h2>Phân loại &amp; tồn kho</h2>
                    <p>Mỗi dòng là một tổ hợp màu sắc và size. Tồn kho dùng để kiểm tra khi khách đặt hàng.</p>
                </div>
            </div>

            <?php if (isset($errors['variants'])): ?>
                <div class="alert alert-error" style="margin-bottom:14px">
                    <span class="alert-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
                    </span>
                    <p><?= e($errors['variants']) ?></p>
                </div>
            <?php endif; ?>

            <div class="variant-editor">
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width:38%">Màu sắc</th>
                                <th style="width:18%">Size</th>
                                <th style="width:22%">Tồn kho</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody data-variant-rows>
                            <?php foreach ($variantRows as $idx => $row): ?>
                                <?php $rowErr = $variantErrors[$idx] ?? []; ?>
                                <tr>
                                    <td>
                                        <input type="hidden" name="variant_id[<?= (int) $idx ?>]" value="<?= (int) $row['variant_id'] ?>">
                                        <input type="text" name="color[<?= (int) $idx ?>]" value="<?= e((string) $row['color']) ?>" maxlength="30" placeholder="Trắng" aria-label="Màu sắc">
                                        <?php if (isset($rowErr['color'])): ?><span class="field-error"><?= e($rowErr['color']) ?></span><?php endif; ?>
                                    </td>
                                    <td>
                                        <input type="number" name="size[<?= (int) $idx ?>]" value="<?= e((string) $row['size']) ?>" min="30" max="50" placeholder="42" aria-label="Size">
                                        <?php if (isset($rowErr['size'])): ?><span class="field-error"><?= e($rowErr['size']) ?></span><?php endif; ?>
                                    </td>
                                    <td>
                                        <input type="number" name="stock[<?= (int) $idx ?>]" value="<?= e((string) $row['stock']) ?>" min="0" max="9999" placeholder="10" aria-label="Tồn kho">
                                        <?php if (isset($rowErr['stock'])): ?><span class="field-error"><?= e($rowErr['stock']) ?></span><?php endif; ?>
                                    </td>
                                    <td style="text-align:right">
                                        <button type="button" class="icon-btn" data-remove-row aria-label="Xóa phân loại" title="Xóa dòng">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-outline btn-sm" style="margin-top:14px" data-add-variant>+ Thêm phân loại</button>
            </div>

            <template data-variant-template>
                <tr>
                    <td>
                        <input type="hidden" name="variant_id[__INDEX__]" value="0">
                        <input type="text" name="color[__INDEX__]" value="" maxlength="30" placeholder="Trắng" aria-label="Màu sắc">
                    </td>
                    <td>
                        <input type="number" name="size[__INDEX__]" value="" min="30" max="50" placeholder="42" aria-label="Size">
                    </td>
                    <td>
                        <input type="number" name="stock[__INDEX__]" value="0" min="0" max="9999" aria-label="Tồn kho">
                    </td>
                    <td style="text-align:right">
                        <button type="button" class="icon-btn" data-remove-row aria-label="Xóa phân loại" title="Xóa dòng">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                        </button>
                    </td>
                </tr>
            </template>
        </div>
    </div>

    <aside class="form-side">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Hiển thị</h2>
                    <p>Trạng thái bán của sản phẩm.</p>
                </div>
            </div>

            <label class="checkbox-row">
                <input type="checkbox" name="is_active" value="1"<?= (int) $form['is_active'] === 1 ? ' checked' : '' ?>>
                <span>Đang bán trên cửa hàng</span>
            </label>
            <p class="field-hint" style="margin-top:8px">Bỏ chọn để ẩn sản phẩm. Khách sẽ không xem hoặc đặt được sản phẩm đang ẩn.</p>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Ảnh sản phẩm</h2>
                    <p>Dán đường dẫn ảnh hoặc đường dẫn trong thư mục dự án.</p>
                </div>
            </div>

            <div class="field<?= isset($errors['image_url']) ? ' has-error' : '' ?>">
                <label for="image_url">Đường dẫn ảnh</label>
                <input type="text" id="image_url" name="image_url" value="<?= e($form['image_url']) ?>" maxlength="255"
                       placeholder="images/products/ten-anh.jpg" data-image-url>
                <?php if (isset($errors['image_url'])): ?><span class="field-error"><?= e($errors['image_url']) ?></span><?php endif; ?>
            </div>

            <div class="image-preview" data-image-preview data-placeholder="<?= e(asset('img/placeholder.svg')) ?>"
                 data-base="<?= e(BASE_URL) ?>"
                 style="background-image:url('<?= e(product_image($previewSource)) ?>')" role="img" aria-label="Xem trước ảnh sản phẩm"></div>
        </div>

        <div class="panel">
            <button class="btn btn-primary btn-lg btn-block" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Tạo sản phẩm' ?></button>
            <a class="btn btn-ghost btn-block" style="margin-top:8px" href="<?= url('admin/products.php') ?>">Hủy</a>
        </div>
    </aside>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
