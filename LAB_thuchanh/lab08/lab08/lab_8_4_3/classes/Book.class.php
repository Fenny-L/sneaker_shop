<?php
class Book extends Db {
    
    // Lấy tất cả sách
    public function getAll() {
        return $this->query("SELECT * FROM book")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Thêm sách mới
    public function add($id, $name, $price, $desc, $pub, $cat) {
        $sql = "INSERT INTO book(book_id, book_name, price, description, pub_id, cat_id) 
                VALUES(:id, :name, :price, :desc, :pub, :cat)";
        $params = [
            ":id" => $id, ":name" => $name, ":price" => $price, 
            ":desc" => $desc, ":pub" => $pub, ":cat" => $cat
        ];
        $this->query($sql, $params);
    }

    // Xóa sách
    public function delete($id) {
        $this->query("DELETE FROM book WHERE book_id = :id", [":id" => $id]);
    }

    // Lấy danh sách NXB (cho Dropdown)
    public function getPublishers() {
        return $this->query("SELECT * FROM publisher")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách Loại (cho Dropdown)
    public function getCategories() {
        return $this->query("SELECT * FROM category")->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>