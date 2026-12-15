<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Bài 5.2 - Kiểm tra chuỗi đối xứng</title>
</head>

<body>
    <h2>5.2 Viết hàm kiểm tra một chuỗi có đối xứng không</h2>
    
    <?php
    /**
     * Hàm kiểm tra chuỗi đối xứng (Palindrome) - Phiên bản đơn giản
     * So sánh chính xác từng ký tự (phân biệt chữ hoa/thường)
     * * @param string $str Chuỗi đầu vào
     * @return bool True nếu đối xứng, False nếu không
     */
    function kiemTraDoiXung($str) {
        // Dùng hàm strrev() (String Reverse) để đảo ngược chuỗi
        $chuoiDaoNguoc = strrev($str);
        
        // So sánh chuỗi gốc với chuỗi đảo ngược
        // Trả về true nếu chúng giống hệt nhau
        return $str == $chuoiDaoNguoc;
    }

    // --- Phần thực thi và kiểm tra ---
    
    // Hàm trợ giúp để in kết quả cho đẹp
    function inKetQua($chuoi) {
        if (kiemTraDoiXung($chuoi)) {
            echo "<li>Chuỗi '<strong>$chuoi</strong>' <span style='color:green;'>LÀ</span> chuỗi đối xứng.</li>";
        } else {
            echo "<li>Chuỗi '<strong>$chuoi</strong>' <span style='color:red;'>KHÔNG</span> phải là chuỗi đối xứng.</li>";
        }
    }
    
    echo "<ul>";
    // Ví dụ từ đề bài
    inKetQua("abcba");
    inKetQua("abcdba");
    
    // Các ví dụ thêm
    inKetQua("level");
    inKetQua("madam");
    inKetQua("hello");
    
    // Lưu ý trường hợp phân biệt chữ hoa/thường
    inKetQua("Madam"); // Sẽ báo KHÔNG đối xứng
    echo "</ul>";
    
    
    // --- PHIÊN BẢN NÂNG CAO ---
    // (Không phân biệt chữ hoa/thường và bỏ qua dấu cách/dấu câu)
    
    function kiemTraDoiXung_NangCao($str) {
        // 1. Chuyển về chữ thường
        $str = strtolower($str);
        // 2. Loại bỏ tất cả ký tự không phải là chữ cái hoặc số
        // (Bỏ dấu cách, dấu phẩy, dấu hai chấm...)
        $str = preg_replace('/[^a-z0-9]/', '', $str);
        
        // 3. Kiểm tra đối xứng như bình thường
        return $str == strrev($str);
    }
    
    echo "<h3>Phiên bản nâng cao (Bỏ qua dấu câu, dấu cách, chữ hoa):</h3>";
    
    $chuoiNangCao1 = "A man, a plan, a canal: Panama";
    $chuoiNangCao2 = "Madam, I'm Adam";

    if(kiemTraDoiXung_NangCao($chuoiNangCao1)){
         echo "<li>'<i>$chuoiNangCao1</i>' LÀ chuỗi đối xứng.</li>";
    }
    if(kiemTraDoiXung_NangCao($chuoiNangCao2)){
         echo "<li>'<i>$chuoiNangCao2</i>' LÀ chuỗi đối xứng.</li>";
    }
    
    ?>

</body>
</html>