<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Bài 5.5 - Tính tổng SỐ trong chuỗi</title>
</head>

<body>
    <h2>5.5 Viết hàm tính tổng các SỐ có trong một chuỗi</h2>
    
    <?php
    /**
     * Hàm tính tổng các SỐ (không phải chữ số) có trong một chuỗi.
     * Sử dụng Regular Expression (preg_match_all)
     *
     * @param string $str Chuỗi đầu vào (ví dụ: "ngay15thang7nam2015")
     * @return int Tổng các số
     */
    function tinhTongSoTrongChuoi($str) {
        
        // 1. Dùng preg_match_all để tìm tất cả các chuỗi con
        //    khớp với mẫu '\d+' (một hoặc nhiều chữ số liên tiếp)
        //    Kết quả được lưu vào mảng $matches
        preg_match_all('/\d+/', $str, $matches);
        
        // $matches[0] sẽ chứa mảng các số tìm được.
        // Ví dụ với "ngay15thang7nam2015", $matches[0] sẽ là:
        // [ '15', '7', '2015' ]
        
        // 2. Lấy mảng kết quả (ở $matches[0]) và tính tổng
        //    array_sum() sẽ cộng tất cả các phần tử trong mảng
        //    Nếu $matches[0] là mảng rỗng (không tìm thấy số), array_sum() trả về 0.
        return array_sum($matches[0]);
    }

    // --- Phần thực thi và kiểm tra ---
    
    $chuoiViDu = "ngay15thang7nam2015";
    $ketQua = tinhTongSoTrongChuoi($chuoiViDu);
    
    echo "<p>Chuỗi ban đầu: '<strong>$chuoiViDu</strong>'</p>";
    echo "<p>Tổng các số = 15 + 7 + 2015 = <strong>$ketQua</strong> (Kết quả: 2037)</p>";

    // --- Ví dụ thêm ---
    $chuoiViDu2 = "Lop K21 co 45 sinh vien, 12 nu, 33 nam. Lop K20 co 50 SV.";
    $ketQua2 = tinhTongSoTrongChuoi($chuoiViDu2);
    echo "<hr>";
    echo "<p>Chuỗi ban đầu: '<strong>$chuoiViDu2</strong>'</p>";
    echo "<p>Tổng các số = 21 + 45 + 12 + 33 + 20 + 50 = <strong>$ketQua2</strong> (Kết quả: 181)</p>";
    ?>

</body>
</html>