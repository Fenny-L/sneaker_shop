<?php
// --- PHẦN 1: LẤY DỮ LIỆU (Giống câu b, c) ---
$url = "https://vnexpress.net/the-thao";
// Tạo context để bỏ qua lỗi SSL trên Localhost
$arrContextOptions = array(
    "ssl" => array(
        "verify_peer" => false,
        "verify_peer_name" => false,
    ),
);
$content = file_get_contents($url, false, stream_context_create($arrContextOptions));

if ($content) {
    // --- PHẦN 2: CÂU D - LỌC VÀ IN DỮ LIỆU ---

    // 1. Xây dựng Pattern (Mẫu lọc)
    // Ý nghĩa: Tìm chuỗi bắt đầu bằng <div class="title_news">
    // Lấy tất cả nội dung ở giữa (.*)
    // Kết thúc bằng </div>
    $pattern = '/<div class="title_news">.*<\/div>/imsU';

    // 2. Thực hiện lọc bằng hàm preg_match_all
    // $matches: Biến mảng sẽ chứa kết quả tìm được
    preg_match_all($pattern, $content, $matches);

    // 3. In dữ liệu ra màn hình bằng print_r (Dạng mảng thô)
    echo "<h3>Kết quả dữ liệu thô (Array):</h3>";
    echo "<pre>"; // Thẻ pre giúp hiển thị mảng đẹp, dễ nhìn cấu trúc
    print_r($matches);
    echo "</pre>";

} else {
    echo "Không lấy được dữ liệu từ website.";
}
?>