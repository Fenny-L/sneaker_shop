<?php
// Mảng gốc từ lab4_2
$a = array(1, -3, 5); 
$b = array("a"=>2, "b"=>4, "c"=>-6);

echo "<h2>Vận dụng 4.2: Sửa đổi lab4_2</h2>";

//---------------------------------------------------------
echo "<h3>a. Đếm số phần tử có giá trị dương của mảng \$a</h3>";

$dem_duong_a = 0; // 1. Khởi tạo biến đếm

echo "Mảng \$a ban đầu: ";
print_r($a);
echo "<br>";

// 2. Dùng foreach để duyệt qua mảng $a
foreach($a as $value)
{
    // 3. Kiểm tra nếu giá trị lớn hơn 0
	if ($value > 0) {
        $dem_duong_a++; // 4. Tăng biến đếm
    }
}

echo "==> Kết quả: Số phần tử dương trong mảng \$a là: <b>$dem_duong_a</b>";

//---------------------------------------------------------
echo "<hr><h3>b. Tạo mảng \$c (từ các phần tử dương của mảng \$b)</h3>";

$c = array(); // 1. Khởi tạo mảng $c rỗng

echo "Mảng \$b ban đầu: ";
print_r($b);
echo "<br>";

// 2. Dùng foreach để duyệt mảng $b, lấy cả key và value
foreach($b as $key => $value)
{
    // 3. Kiểm tra nếu giá trị lớn hơn 0
    if ($value > 0) {
        // 4. Thêm cặp key-value này vào mảng $c
        $c[$key] = $value;
    }
}

echo "==> Kết quả: Mảng \$c mới (chỉ chứa phần tử dương) là: <br>";
print_r($c);

?>