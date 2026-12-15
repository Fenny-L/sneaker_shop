<?php
// --- CÂU B: Lấy dữ liệu ---

// 1. Đường dẫn website cần lấy (Lưu ý: VnExpress giờ bắt buộc dùng https)
$url = "https://vnexpress.net/the-thao";

// 2. Cấu hình context để bỏ qua lỗi SSL (Quan trọng với XAMPP/Localhost)
// Nếu không có đoạn này, bạn dễ bị lỗi "Unable to find the socket transport ssl"
$arrContextOptions=array(
    "ssl"=>array(
        "verify_peer"=>false,
        "verify_peer_name"=>false,
    ),
);  

// 3. Dùng file_get_contents với cấu hình trên
// Hàm này sẽ "cào" toàn bộ mã HTML của trang VnExpress về biến $content
$content = file_get_contents($url, false, stream_context_create($arrContextOptions));

// --- CÂU C: In kết quả ra màn hình ---

if ($content === FALSE) {
    // Trường hợp lỗi không lấy được
    echo "Lỗi: Không thể lấy dữ liệu! Hãy kiểm tra lại mạng hoặc allow_url_fopen.";
} else {
    // Trường hợp thành công:
    // Khi echo ra, trình duyệt sẽ cố gắng hiển thị trang web đó ngay tại đây.
    // Giao diện có thể bị vỡ do thiếu CSS/JS gốc, nhưng ĐÓ LÀ KẾT QUẢ ĐÚNG.
    echo $content;
}
?>