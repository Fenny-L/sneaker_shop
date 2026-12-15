<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Bài 4.2 - Tìm n nhỏ nhất</title>
</head>

<body>
    <h2>4.2 Tìm n nhỏ nhất sao cho 1 + 2 + ... + n > 1000</h2>
    
    <hr>
    
    <h3>Giải bằng DO...WHILE:</h3>
    <?php
    $tong = 0;
    $n = 0;
    
    // Thực hiện cộng trước, sau đó kiểm tra điều kiện
    do {
        $n++;          // Tăng n lên 1 (lần đầu n=1, sau đó n=2, 3...)
        $tong += $n;   // Cộng n hiện tại vào tổng
    } while ($tong <= 1000); // Lặp lại chừng nào tổng VẪN CÒN nhỏ hơn hoặc bằng 1000

    echo "Khi n = <strong>$n</strong>, ta có tổng S = 1 + ... + $n = <strong>$tong</strong>.<br/>";
    echo "Vậy, n nhỏ nhất để tổng > 1000 là: <strong>$n</strong>";
    ?>
    
    <hr>

    <h3>Giải bằng WHILE (Cách 2):</h3>
    <?php
    $tong_2 = 0;
    $n_2 = 0;
    
    // Kiểm tra điều kiện "tổng <= 1000" trước khi lặp
    while ($tong_2 <= 1000) {
        $n_2++;
        $tong_2 += $n_2;
    }

    echo "Khi n = <strong>$n_2</strong>, ta có tổng S = 1 + ... + $n_2 = <strong>$tong_2</strong>.<br/>";
    echo "Vậy, n nhỏ nhất để tổng > 1000 là: <strong>$n_2</strong>";
    ?>

</body>
</html>