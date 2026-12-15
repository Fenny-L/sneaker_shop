<?php
class User extends Db {

    // 1. Đăng ký (Thêm user mới)
    public function register($username, $password, $email, $fullname) {
        $sql = "INSERT INTO user(username, password, email, full_name) VALUES(:u, :p, :e, :f)";
        // Mật khẩu nên được mã hóa MD5 hoặc password_hash trước khi lưu
        $params = [
            ":u" => $username,
            ":p" => md5($password), 
            ":e" => $email,
            ":f" => $fullname
        ];
        $this->query($sql, $params);
    }

    // 2. Đăng nhập (Kiểm tra user tồn tại)
    public function login($username, $password) {
        $sql = "SELECT * FROM user WHERE username = :u AND password = :p";
        $params = [
            ":u" => $username,
            ":p" => md5($password)
        ];
        $stmt = $this->query($sql, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC); // Trả về thông tin user nếu đúng, false nếu sai
    }

    // 3. Sửa đổi thông tin
    public function update($id, $email, $fullname) {
        $sql = "UPDATE user SET email = :e, full_name = :f WHERE user_id = :id";
        $params = [
            ":e" => $email,
            ":f" => $fullname,
            ":id" => $id
        ];
        $this->query($sql, $params);
    }
}
?>