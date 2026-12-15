<?php
class Cart extends Db {

    // Khởi tạo giỏ hàng nếu chưa có
    public function __construct() {
        parent::__construct(); // Gọi construct của Db để kết nối
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }
    }

    // 1. Thêm sản phẩm vào giỏ (Lưu trong Session)
    public function add($id, $quantity = 1) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] += $quantity; // Có rồi thì tăng số lượng
        } else {
            $_SESSION['cart'][$id] = $quantity; // Chưa có thì thêm mới
        }
    }

    // 2. Xóa sản phẩm khỏi giỏ
    public function remove($id) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
    }

    // 3. Hiển thị giỏ hàng (Cần kết nối DB để lấy tên và giá sách)
    public function getCartDetails() {
        $listItems = [];
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $id => $qty) {
                // Truy vấn lấy tên và giá từ bảng book
                $sql = "SELECT book_name, price, img FROM book WHERE book_id = :id";
                $stmt = $this->query($sql, [":id" => $id]);
                $book = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($book) {
                    $book['qty'] = $qty;
                    $book['subtotal'] = $book['price'] * $qty;
                    $listItems[$id] = $book;
                }
            }
        }
        return $listItems;
    }
    
    // 4. Tính tổng tiền
    public function getTotal() {
        $total = 0;
        $items = $this->getCartDetails();
        foreach($items as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }
}
?>