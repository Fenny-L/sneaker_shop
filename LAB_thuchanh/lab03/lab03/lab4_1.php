<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Bài 4.1 - Tính tổng số chẵn</title>
</head>

<body>
    <h2>4.1 Sử dụng vòng lặp FOR để tính tổng các số chẵn từ 2 đến 100</h2>
    
    <?php
    // Khởi tạo biến để lưu tổng
    $tongChan = 0;

    // Sử dụng vòng lặp for
    // - Bắt đầu: $i = 2 (số chẵn đầu tiên)
    // - Điều kiện: $i <= 100 (bao gồm 100)
    // - Bước nhảy: $i += 2 (chỉ duyệt qua các số chẵn)
    for ($i = 2; $i <= 100; $i += 2) {
        $tongChan += $i; // Cộng số chẵn hiện tại vào tổng
    }

    // In kết quả ra màn hình
    echo "Tổng các số chẵn từ 2 đến 100 là: <strong>$tongChan</strong>";
    ?>

</body>
</html>