<?php
class Book extends Db {
    
    // --- 1. CÁC HÀM PHỤC VỤ PHÂN TRANG (MỚI) ---

    // Đếm tổng số sách đang có trong CSDL
    public function countAll() {
        $sql = "SELECT COUNT(*) as total FROM book";
        $stmt = $this->query($sql);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Lấy sách theo giới hạn (Limit)
    // $start: Vị trí bắt đầu lấy
    // $limit: Số lượng lấy mỗi lần
    public function getPage($start, $limit) {
        $sql = "SELECT * FROM book LIMIT :start, :limit";
        $stmt = $this->conn->prepare($sql);
        
        // Lưu ý: LIMIT trong MySQL bắt buộc tham số phải là số nguyên (INT)
        $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- 2. CÁC HÀM CŨ (THÊM, XÓA, LẤY DANH MỤC) ---

    public function add($id, $name, $price, $desc, $pub, $cat) {
        $sql = "INSERT INTO book(book_id, book_name, price, description, pub_id, cat_id) 
                VALUES(:id, :name, :price, :desc, :pub, :cat)";
        $params = [
            ":id" => $id, ":name" => $name, ":price" => $price, 
            ":desc" => $desc, ":pub" => $pub, ":cat" => $cat
        ];
        $this->query($sql, $params);
    }

    public function delete($id) {
        $this->query("DELETE FROM book WHERE book_id = :id", [":id" => $id]);
    }

    public function getPublishers() {
        return $this->query("SELECT * FROM publisher")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategories() {
        return $this->query("SELECT * FROM category")->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>