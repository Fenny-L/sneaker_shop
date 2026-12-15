<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Bài 4.3 - Kiểm tra SNT bằng DO...WHILE</title>
</head>

<body>
    <h2>4.3 Kiểm tra số nguyên tố (dùng DO...WHILE)</h2>
    <?php
    // Kết hợp hàm và vòng lặp
    function KiemTraNguyenTo_DoWhile($x) {
        // bool: kiểu trả về là boolean (true/false)
        
        // 1. Các trường hợp cơ bản
        if ($x < 2) {
            return false;
        }
        if ($x == 2) {
            return true;
        }

        // 2. Chuyển đổi từ FOR sang DO...WHILE
        
        // Khởi tạo biến lặp
        $i = 2;

        do {
            // Logic kiểm tra
            if ($x % $i == 0) {
                return false; // Tìm thấy ước số, không phải SNT
            }
            
            // Bước nhảy
            $i++;

        } while ($i <= sqrt($x)); // Điều kiện lặp
        
        // 3. Nếu vòng lặp kết thúc mà không return false
        // thì x là số nguyên tố
        return true;
    }


    // --- Phần kịch bản chính ---
    $soCanKiemTra = 12; // Số từ bài lab 3.4
    if (KiemTraNguyenTo_DoWhile($soCanKiemTra)) {
        echo "$soCanKiemTra là số nguyên tố";
    } else {
        echo "$soCanKiemTra <strong>không phải số nguyên tố</strong>";
    }

    echo "<br/>";

    // Thử một số nguyên tố
    $soCanKiemTra_2 = 7;
    if (KiemTraNguyenTo_DoWhile($soCanKiemTra_2)) {
        echo "$soCanKiemTra_2 <strong>là số nguyên tố</strong>";
    } else {
        echo "$soCanKiemTra_2 không phải số nguyên tố";
    }
    ?>

</body>
</html>