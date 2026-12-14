</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="logo logo-light" href="<?= url('index.php') ?>">BuySneak<span class="logo-dot" aria-hidden="true"></span></a>
            <p>Đôi giày đúng gu cho mỗi bước chân. Sneaker chính hãng, chọn lọc từ những thương hiệu bạn tin.</p>
            <div class="footer-socials">
                <a href="#" aria-label="Facebook">Facebook</a>
                <a href="#" aria-label="Instagram">Instagram</a>
                <a href="#" aria-label="TikTok">TikTok</a>
            </div>
        </div>

        <div class="footer-col">
            <h4>Mua sắm</h4>
            <ul>
                <li><a href="<?= url('products.php') ?>">Tất cả sản phẩm</a></li>
                <li><a href="<?= url('products.php?sort=price_asc') ?>">Giá tốt nhất</a></li>
                <li><a href="<?= url('index.php#thuong-hieu') ?>">Thương hiệu</a></li>
                <li><a href="<?= url('cart.php') ?>">Giỏ hàng</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Hỗ trợ</h4>
            <ul>
                <li><a href="<?= url('orders.php') ?>">Theo dõi đơn hàng</a></li>
                <li><a href="<?= url('index.php#chinh-sach') ?>">Chính sách đổi trả</a></li>
                <li><a href="<?= url('index.php#chinh-sach') ?>">Vận chuyển &amp; giao nhận</a></li>
                <li><a href="<?= url('index.php#chinh-sach') ?>">Hướng dẫn chọn size</a></li>
            </ul>
        </div>

        <div class="footer-col footer-contact">
            <h4>Liên hệ</h4>
            <ul>
                <li><?= e(SHOP_ADDRESS) ?></li>
                <li><a href="tel:<?= e(preg_replace('/\s+/', '', SHOP_PHONE)) ?>"><?= e(SHOP_PHONE) ?></a></li>
                <li><a href="mailto:<?= e(SHOP_EMAIL) ?>"><?= e(SHOP_EMAIL) ?></a></li>
                <li class="muted">Thứ 2 – Chủ nhật · 9:00 – 21:00</li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>&copy; 2026 BuySneak. Tất cả các quyền được bảo lưu.</p>
        <div class="pay-methods" aria-label="Phương thức thanh toán">
            <span>COD</span>
            <span>Chuyển khoản</span>
            <span>Visa</span>
            <span>Mastercard</span>
        </div>
    </div>
</footer>
</body>
</html>
