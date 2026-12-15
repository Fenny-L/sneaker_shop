<?php
class Db {
    protected $conn;

    public function __construct() {
        // Kết nối CSDL sử dụng thông số từ config
        try {
            $this->conn = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8", DB_USER, DB_PASS);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Lỗi kết nối: " . $e->getMessage());
        }
    }

    // Hàm thực thi truy vấn chung (Query)
    // $sql: Câu lệnh SQL
    // $params: Mảng tham số truyền vào (để chống hack SQL Injection)
    public function query($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt; // Trả về đối tượng Statement
    }
}
?>