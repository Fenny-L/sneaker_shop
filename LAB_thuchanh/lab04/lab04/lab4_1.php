<?php
// Mảng gốc từ lab4_1
$a = array(1, 3, 5); 
$b = array("a"=>2, "b"=>4, "c"=>6);

echo "<h2>Vận dụng 4.1: Sửa đổi lab4_1</h2>";

//---------------------------------------------------------
echo "<h3>Trường hợp 1: Thay đổi dữ liệu nếu KEY tồn tại</h3>";

$key_to_change = 'b';
$new_value = 99;

echo "Mảng \$b ban đầu: <br>";
print_r($b);
echo "<br>";

if (isset($b[$key_to_change])) {
    echo "==> Tìm thấy key '$key_to_change', thay đổi giá trị thành $new_value... <br>";
    $b[$key_to_change] = $new_value;
} else {
    echo "==> Không tìm thấy key '$key_to_change'.<br>";
}

echo "Mảng \$b sau khi thay đổi: <br>";
print_r($b);

//---------------------------------------------------------
echo "<hr><h3>Trường hợp 2: Xóa phần tử nếu KEY tồn tại</h3>";

// Reset lại mảng b cho ví dụ này
$b = array("a"=>2, "b"=>4, "c"=>6); 
$key_to_delete = 'a';

echo "Mảng \$b ban đầu: <br>";
print_r($b);
echo "<br>";

if (isset($b[$key_to_delete])) {
    echo "==> Tìm thấy key '$key_to_delete', tiến hành xóa... <br>";
    unset($b[$key_to_delete]);
} else {
    echo "==> Không tìm thấy key '$key_to_delete'.<br>";
}

echo "Mảng \$b sau khi xóa: <br>";
print_r($b);

//---------------------------------------------------------
echo "<hr><h3>Trường hợp 3: Xóa phần tử nếu GIÁ TRỊ (VALUE) tồn tại</h3>";
echo "Mảng \$a ban đầu: <br>";
print_r($a);
echo "<br>";

$value_to_delete = 3;

// Bước 1: Tìm key (chỉ số) của giá trị cần xóa
// array_search() sẽ trả về key nếu tìm thấy, hoặc false nếu không
$key = array_search($value_to_delete, $a);

// Bước 2: Kiểm tra và xóa
if ($key !== false) {
    echo "==> Tìm thấy giá trị $value_to_delete tại key $key, tiến hành xóa... <br>";
    unset($a[$key]);
} else {
    echo "==> Không tìm thấy giá trị $value_to_delete trong mảng.<br>";
}

echo "Mảng \$a sau khi xóa: <br>";
print_r($a);

?>