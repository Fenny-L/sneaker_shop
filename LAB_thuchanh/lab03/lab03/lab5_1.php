<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Bài 5.1 - Nâng cao: N số nguyên tố đầu tiên</title>
</head>

<body>
    <h2>5.1 Xuất $n$ số nguyên tố đầu tiên</h2>
    
    <?php
    // 1. ĐỊNH NGHĨA HÀM KIỂM TRA SỐ NGUYÊN TỐ (từ Lab 3.4)
    // ---------------------------------------------------
    function kiemtranguyento($x) {
        if ($x < 2) {
            return false;
        }
        if ($x == 2) {
            return true;
        }
        // Kiểm tra số chẵn (sau số 2)
        if ($x % 2 == 0) {
            return false;
        }
        // Chỉ cần kiểm tra các ước số lẻ, từ 3 đến căn bậc 2 của x
        for ($i = 3; $i <= sqrt($x); $i += 2) {
            if ($x % $i == 0) {
                return false; // Tìm thấy ước số, không phải SNT
            }
        }
        return true; // Không tìm thấy ước số nào
    }


    // 2. KỊCH BẢN CHÍNH: TÌM N SỐ NGUYÊN TỐ
    // ---------------------------------------------------

    // Thiết lập số lượng SNT cần tìm
    $n = 10;
    
    echo "<p><strong>$n</strong> số nguyên tố đầu tiên là:</p>";
    
    $dem = 0;          // Biến đếm số lượng SNT đã tìm thấy
    $soKiemTra = 2;    // Số tự nhiên bắt đầu kiểm tra (số 2 là SNT đầu tiên)
    $ketQua = array(); // Mảng để lưu trữ các SNT tìm được
    
    // Vòng lặp 'while' sẽ chạy MÃI MÃI cho đến khi 'dem' bằng 'n'
    while ($dem < $n) 
    {
        // Gọi hàm để kiểm tra
        if (kiemtranguyento($soKiemTra)) {
            // Nếu ĐÚNG là số nguyên tố:
            $dem++; // 1. Tăng biến đếm
            $ketQua[] = $soKiemTra; // 2. Thêm số này vào mảng kết quả
        }
        
        // Dù là SNT hay không, ta vẫn phải kiểm tra số tiếp theo
        $soKiemTra++;
    }
    
    // 3. IN KẾT QUẢ
    // ---------------------------------------------------
    // Hàm implode: Nối các phần tử của mảng thành một chuỗi, 
    // cách nhau bởi dấu ", "
    echo implode(", ", $ketQua);
    ?>

</body>
</html>