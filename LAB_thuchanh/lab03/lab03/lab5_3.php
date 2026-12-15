<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Bài 5.3 - Tính tổng chữ số trong chuỗi</title>
</head>

<body>
    <h2>5.3 Viết hàm tính tổng các chữ số có trong một chuỗi</h2>
    
    <?php
    /**
     * Hàm tính tổng các chữ số có trong một chuỗi.
     * Sử dụng vòng lặp và hàm ctype_digit()
     *
     * @param string $str Chuỗi đầu vào (ví dụ: "ngay15thang7nam2015")
     * @return int Tổng các chữ số
     */
    function tinhTongChuSoTrongChuoi($str) {
        $tong = 0;
        $doDai = strlen($str);
        
        // Duyệt qua từng ký tự trong chuỗi
        for ($i = 0; $i < $doDai; $i++) {
            $kyTu = $str[$i];
            
            // Kiểm tra xem ký tự có phải là một chữ số (0-9) hay không
            // ctype_digit() là hàm kiểm tra ký tự có phải là SỐ hay không
            if (ctype_digit($kyTu)) {
                // Nếu là chữ số, ép kiểu về số nguyên và cộng vào tổng
                // (Mặc dù PHP tự động ép kiểu, (int) rõ ràng hơn)
                $tong += (int)$kyTu;
            }
        }
        
        return $tong;
    }

    // --- Phần thực thi và kiểm tra ---
    
    $chuoiViDu = "ngay15thang7nam2015";
    $ketQua = tinhTongChuSoTrongChuoi($chuoiViDu);
    
    echo "<p>Chuỗi ban đầu: '<strong>$chuoiViDu</strong>'</p>";
    echo "<p>Tổng các chữ số = 1+5+7+2+0+1+5 = <strong>$ketQua</strong> (Kết quả: 21)</p>";

    // --- Ví dụ thêm ---
    $chuoiViDu2 = "BaicuaToi la 123, sdt la 0987.654.321";
    $ketQua2 = tinhTongChuSoTrongChuoi($chuoiViDu2);
    echo "<hr>";
    echo "<p>Chuỗi ban đầu: '<strong>$chuoiViDu2</strong>'</p>";
    echo "<p>Tổng các chữ số = 1+2+3+0+9+8+7+6+5+4+3+2+1 = <strong>$ketQua2</strong> (Kết quả: 51)</p>";
    ?>

</body>
</html>