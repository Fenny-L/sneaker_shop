<?php
/*
Hàm BCC: Tạo bảng cửu chương cho số $n với màu sắc tùy chỉnh.
*/
function BCC(
    $n, 
    $colorHead = "#660000", // Màu nền tiêu đề mặc định (Đỏ sậm)
    $color1 = "#CCCCCC", // Màu nền dòng lẻ mặc định (Xám nhạt)
    $color2 = "#FFFFFF" // Màu nền dòng chẵn mặc định (Trắng)
)
{
    // Bắt đầu tổng hợp chuỗi HTML
    $html = "<h3>Bảng Cửu Chương của $n</h3>";
    $html .= "<table border='1' cellspacing='0' cellpadding='5' style='border-collapse: collapse; width: 250px;'>";
    
    // Dòng tiêu đề (sử dụng $colorHead)
    // Sửa lỗi: colspan='2' vì chỉ có 2 cột
    $html .= "<tr style='background-color: $colorHead; color: white;'><td colspan='2'>Bảng cửu chương $n</td></tr>";
    
    for ($i = 1; $i <= 10; $i++) {
        $result = $n * $i;
        
        // Xác định màu nền cho dòng
        // Nếu $i lẻ ($i % 2 != 0) dùng $color1, ngược lại dùng $color2.
        $row_color = ($i % 2 != 0) ? $color1 : $color2;
        
        $html .= "<tr style='background-color: $row_color;'>";
        $html .= "<td>$n x $i</td>";
        $html .= "<td>$result</td>";
        $html .= "</tr>";
    }
    
    $html .= "</table>";
    return $html; // Trả về chuỗi HTML
}

// Hàm BanCo: Tạo bàn cờ vua
function BanCo($size = 8)
{
    // Kích thước 1 ô định cho 30px
    $cell_size = 30;
    
    $html = "<h3>Bàn Cờ Vua ($size x $size)</h3>";
    $html .= "<div id='banco' style='width: " . ($size * $cell_size) . "px; border: 1px solid #000;'>";
    
    for ($i = 1; $i <= $size; $i++) {
        // clear:both đảm bảo bắt đầu hàng mới (dùng sau vế float)
        $html .= "<div style='clear:both;'></div>"; 
        for ($j = 1; $j <= $size; $j++) {
            // Logic bàn cờ (Hàng + Cột) % 2
            $color = (($i + $j) % 2 == 0) ? "white" : "black";
            $text_color = ($color == "black") ? "white" : "black";
            
            $html .= "<div style='float: left; width: {$cell_size}px; 
                      height: {$cell_size}px; 
                      background-color: $color; color: $text_color; 
                      text-align: center; line-height: {$cell_size}px; 
                      font-size: 10px;'
                      >";
            $html .= "$i - $j"; // In tọa độ
            $html .= "</div>";
        }
    }
    $html .= "</div>"; // Đóng #banco
    
    return $html; // Trả về chuỗi HTML (Sửa lỗi: Đưa return vào trong hàm)
}

// --- Ví dụ cách gọi hàm ---
echo BCC(7);
echo BanCo(8);

?>