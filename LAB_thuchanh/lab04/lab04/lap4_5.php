<?php
/**
 * 5.1. Hàm in mảng ra bảng HTML
 * * @param array $arr Mảng một chiều đầu vào
 */
function showArray($arr)
{
    // Bắt đầu in bảng, dùng border='1' để có style giống hình
    // Thêm 'cellpadding' để tạo khoảng trống bên trong ô (giống '...')
    // Bỏ "border-collapse: collapse;" để có viền kép
    
    echo "<table border='1' cellpadding='8' style='width: 400px;'>";
    
    // In hàng tiêu đề của bảng (giống hệt trong hình)
    echo "<tr style='background-color: #f0f0f0;'>";
    echo "<th>Index</th>";
    echo "<th>Value</th>";
    echo "</tr>";
    
    // Dùng foreach để duyệt qua từng phần tử của mảng
    foreach ($arr as $key => $value)
    {
        // In mỗi cặp key-value ra một hàng <tr>
        echo "<tr>";
        echo "<td>$key</td>";   // Ô chứa Key
        echo "<td>$value</td>"; // Ô chứa Value
        echo "</tr>";
    }
    
    // Kết thúc bảng
    echo "</table>";
}

// --- Phần thực thi (Tạo mảng và gọi hàm) ---

echo "<h2>Vận dụng 5.1 - Hiển thị bảng </h2>";

// 1. Tạo mảng chỉ số (indexed array)
$mang_lop = array("Hùng", "Dũng", "Lan", "Hoa", "An");

echo "<h3>Hiển thị mảng Lớp (Chỉ số):</h3>";
// Gọi hàm để hiển thị
showArray($mang_lop);


// 2. Tạo mảng kết hợp (associative array)
$mang_san_pham = array(
    "sp001" => "Điện thoại",
    "sp002" => "Máy tính",
    "sp003" => "Sạc dự phòng"
);

echo "<br><h3>Hiển thị mảng Sản Phẩm (Kết hợp):</h3>";
// Gọi hàm để hiển thị
showArray($mang_san_pham);

?>