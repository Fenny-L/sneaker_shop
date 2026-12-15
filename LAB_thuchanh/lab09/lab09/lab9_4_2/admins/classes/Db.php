<?php
class Db {
    private $host = 'localhost';
    private $username = 'root'; 
    private $password = '';     
    private $dbname = 'bookstore'; // <--- Đổi tên DB thành bookstore
    
    protected $conn;

    public function __construct() {
        try {
            $this->conn = new PDO("mysql:host=$this->host;dbname=$this->dbname;charset=utf8", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Lỗi kết nối DB: " . $e->getMessage());
        }
    }

    public function selectQuery($sql) {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Hàm thực thi lệnh Thêm / Sửa / Xóa (không trả về dữ liệu)
    public function updateQuery($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return true;
        } catch (PDOException $e) {
            die("Lỗi thực thi SQL: " . $e->getMessage());
        }
    }
}
?>