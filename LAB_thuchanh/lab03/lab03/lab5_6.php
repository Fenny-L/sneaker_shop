<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Bài 5.6 - Loại bỏ khoảng trắng dư thừa</title>
<style>
    pre { 
        background-color: #f5f5f5; 
        border: 1px solid #ccc; 
        padding: 10px; 
        white-space: pre-wrap; /* Cho phép xuống dòng tự động */
    }
</style>
</head>

<body>
    <h2>5.6 Viết hàm loại bỏ các khoảng trắng dư thừa trong một chuỗi</h2>
    
    <?php
    /**
     * Hàm chuẩn hóa chuỗi, loại bỏ các khoảng trắng dư thừa.
     * Bao gồm: đầu, cuối chuỗi và nhiều khoảng trắng liên tiếp ở giữa.
     *
     * @param string $str Chuỗi đầu vào
     * @return string Chuỗi đã được chuẩn hóa
     */
    function chuanHoaKhoangTrang($str) {
        
        // Bước 1: Thay thế MỘT hoặc NHIỀU ký tự khoảng trắng
        // (bao gồm space, tab, newline) bằng MỘT khoảng trắng duy nhất.
        // Ví dụ: "  Hello     World\t!" -> " Hello World !"
        $str = preg_replace('/\s+/', ' ', $str);
        
        // Bước 2: Loại bỏ khoảng trắng (lúc này chỉ còn 1) ở đầu và cuối chuỗi.
        // Ví dụ: " Hello World !" -> "Hello World !"
        $str = trim($str);
        
        return $str;
    }

    // --- Phần thực thi và kiểm tra ---
    
    // Chuỗi test có đủ các trường hợp: 
    // thừa 3 space ở đầu, 4 space ở cuối, 5 space ở giữa, 
    // và 1 tab (\t)
    $chuoiGoc = "   Xin   chào các     bạn!	Đây là bài 5.6.   ";
    
    $chuoiDaXuLy = chuanHoaKhoangTrang($chuoiGoc);
    
    echo "<h4>Chuỗi gốc (trước khi xử lý):</h4>";
    echo "<pre>" . htmlspecialchars($chuoiGoc) . "</pre>";
    
    echo "<h4>Chuỗi sau khi chuẩn hóa:</h4>";
    echo "<pre>" . htmlspecialchars($chuoiDaXuLy) . "</pre>";
    ?>

</body>
</html>