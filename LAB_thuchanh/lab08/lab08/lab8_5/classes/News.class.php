<?php
class News extends Db {
    
    // Phương thức list(): Trả về danh sách tất cả tin tức
    public function getList() {
        $sql = "SELECT * FROM news";
        return $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Phương thức detail($id): Trả về 1 tin theo ID
    public function getDetail($id) {
        $sql = "SELECT * FROM news WHERE id = :id";
        $params = array(":id" => $id);
        $stmt = $this->query($sql, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // (Mở rộng) Lấy tin nổi bật (Hot)
    public function getHotNews() {
        return $this->query("SELECT * FROM news WHERE hot=1 LIMIT 0,10")->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>