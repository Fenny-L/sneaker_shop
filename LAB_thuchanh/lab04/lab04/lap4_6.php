<?php
echo "<h2>Vận dụng 5.2 - Hiển thị mảng 2 chiều</h2>";

// --- 1. Khởi tạo mảng 2 chiều ---
$arr = array();
$r = array("id"=>"sp1", "name"=>"Sản phẩm 1");
$arr[] = $r;
$r = array("id"=>"sp2", "name"=>"Sản phẩm 2");
$arr[] = $r;
$r = array("id"=>"sp3", "name"=>"Sản phẩm 3");
$arr[] = $r;

// --- 2. Duyệt và in mảng ra bảng HTML (Style viền đơn) ---

// Bắt đầu in bảng
// 'border: 1px solid black;' -> Tạo viền 1px màu đen
// 'border-collapse: collapse;' -> Gộp các đường viền lại thành 1
echo "<table style='border: 1px solid black; border-collapse: collapse; width: 500px;'>";

// In hàng tiêu đề của bảng
echo "<tr style='background-color: #f0f0f0;'>";
// Thêm style viền và padding cho tiêu đề <th>
echo "<th style='border: 1px solid black; padding: 8px;'>Stt</th>";
echo "<th style='border: 1px solid black; padding: 8px;'>Mã Sản Phẩm</th>";
echo "<th style='border: 1px solid black; padding: 8px;'>Tên Sản Phẩm</th>";
echo "</tr>";

// Khởi tạo biến $stt
$stt = 1;

// Dùng foreach để duyệt qua mảng $arr
foreach ($arr as $item)
{
    echo "<tr>";
    
    // Thêm style viền và padding cho các ô <td>
    echo "<td style='border: 1px solid black; padding: 8px;'>$stt</td>";
    echo "<td style='border: 1px solid black; padding: 8px;'>" . $item['id'] . "</td>";
    echo "<td style='border: 1px solid black; padding: 8px;'>" . $item['name'] . "</td>";
    
    echo "</tr>";
    
    $stt++;
}

// Kết thúc bảng
echo "</table>";

?>