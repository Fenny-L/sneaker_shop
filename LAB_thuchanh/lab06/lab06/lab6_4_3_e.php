<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Lab 4.3 - Kết quả VnExpress</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 20px; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #ddd; text-align: left; padding: 12px; }
        th { background-color: #9f224e; color: white; } /* Màu đỏ mận của VnExpress */
        tr:nth-child(even) { background-color: #f2f2f2; }
        a { text-decoration: none; color: #333; font-weight: bold;}
    </style>
</head>
<body>

<h3>Tin tức Thể Thao - Lấy từ VnExpress.net</h3>

<?php
// 1. URL VnExpress
$url = "https://vnexpress.net/the-thao";

// 2. Cấu hình bỏ qua lỗi SSL
$arrContextOptions = array(
    "ssl" => array("verify_peer" => false, "verify_peer_name" => false),
);
$content = file_get_contents($url, false, stream_context_create($arrContextOptions));

if ($content) {
    // 3. PATTERN REGEX CẢI TIẾN
    // Lấy nội dung nằm giữa thẻ <a> bên trong thẻ <h3 class="title-news">
    $pattern = '/<h3 class="title-news">.*?<a[^>]*>(.*?)<\/a>/ims';
    
    preg_match_all($pattern, $content, $matches);
    $result_array = $matches[1]; // Lấy nội dung text

    // 4. HIỂN THỊ VÀ LỌC RÁC
    if (count($result_array) > 0) {
        echo "<table>";
        echo "<tr><th width='50'>STT</th><th>Tiêu đề tin tức</th></tr>";
        
        $stt = 1;
        foreach ($result_array as $item) {
            // Bước quan trọng: Làm sạch dữ liệu
            $title = trim(strip_tags(html_entity_decode($item)));

            // --- BỘ LỌC RÁC (FILTER) ---
            // Nếu tiêu đề chứa chữ "articleData" hoặc dấu "{" (dấu hiệu của code JS) thì BỎ QUA ngay
            if (strpos($title, 'articleData') !== false || strpos($title, '{') !== false || $title == "") {
                continue; 
            }

            // Nếu vượt qua bộ lọc thì in ra
            echo "<tr>";
            echo "<td align='center'>" . $stt . "</td>";
            echo "<td>" . $title . "</td>"; 
            echo "</tr>";
            $stt++;
            
            if($stt > 15) break; // Lấy 15 tin
        }
        echo "</table>";
    } else {
        echo "<p>Không tìm thấy tin.</p>";
    }
} else {
    echo "Lỗi kết nối.";
}
?>
</body>
</html>