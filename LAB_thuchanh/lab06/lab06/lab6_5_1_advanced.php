<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Lab 6 - Nâng cao 5.1 (Data Extraction)</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 20px; }
        fieldset { background: #fff; border-radius: 5px; border: 1px solid #ddd; margin-bottom: 20px; }
        legend { font-weight: bold; color: #333; padding: 0 10px; }
        input[type="text"] { width: 80%; padding: 8px; }
        input[type="submit"] { padding: 8px 20px; background: #007bff; color: #fff; border: none; cursor: pointer; }
        input[type="submit"]:hover { background: #0056b3; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 0.9em; }
        th { background-color: #2c3e50; color: white; }
        h3 { color: #d35400; border-bottom: 2px solid #d35400; display: inline-block; margin-top: 30px;}
        .count { color: #888; font-size: 0.8em; font-style: italic; }
    </style>
</head>
<body>

<fieldset>
    <legend>Công cụ trích xuất dữ liệu Website</legend>
    <form method="post">
        Nhập URL trang web: 
        <input type="text" name="url" value="<?php echo isset($_POST['url']) ? $_POST['url'] : 'https://vnexpress.net'; ?>" placeholder="https://...">
        <input type="submit" value="Quét dữ liệu">
    </form>
</fieldset>

<?php
if (isset($_POST['url']) && $_POST['url'] != "") {
    $url = $_POST['url'];

    // 1. Cấu hình lấy nội dung (Bỏ qua SSL)
    $context = stream_context_create([
        "ssl" => ["verify_peer" => false, "verify_peer_name" => false],
        "http" => ["header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)"]
    ]);

    $content = file_get_contents($url, false, $context);

    if ($content) {
        echo "Đang quét: <b>$url</b><br>";

        // --- A. LỌC TẤT CẢ CÁC LINK (HREF) ---
        // Pattern: Tìm href="giá_trị"
        $pattern_link = '/href=["\']?([^"\'>]+)["\']?/i';
        preg_match_all($pattern_link, $content, $matches_link);
        // array_unique để lọc các link trùng nhau
        $links = array_unique($matches_link[1]); 

        // --- B. LỌC EMAIL ---
        // Pattern: chuỗi@chuỗi.đuôi
        $pattern_email = '/[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}/';
        preg_match_all($pattern_email, $content, $matches_email);
        $emails = array_unique($matches_email[0]);

        // --- C. LỌC SỐ ĐIỆN THOẠI ---
        // Pattern: Bắt đầu bằng 0 hoặc +84, theo sau là 9-11 chữ số (cho phép dấu . hoặc khoảng trắng)
        $pattern_phone = '/(0|\+84)[0-9.\s-]{9,15}/';
        preg_match_all($pattern_phone, $content, $matches_phone);
        $phones = array_unique($matches_phone[0]);

        // --- HIỂN THỊ KẾT QUẢ ---

        // 1. Bảng Link
        echo "<h3>Links tìm thấy <span class='count'>(".count($links).")</span></h3>";
        if(count($links) > 0){
            echo "<table><tr><th>STT</th><th>URL (Link)</th></tr>";
            $i=1;
            foreach($links as $link){
                // Chỉ in link bắt đầu bằng http hoặc https cho gọn
                if(strpos($link, 'http') === 0) {
                    echo "<tr><td width='50'>$i</td><td><a href='$link' target='_blank'>$link</a></td></tr>";
                    $i++;
                }
            }
            echo "</table>";
        } else echo "<p>Không tìm thấy link nào.</p>";

        // 2. Bảng Email
        echo "<h3>Emails tìm thấy <span class='count'>(".count($emails).")</span></h3>";
        if(count($emails) > 0){
            echo "<table><tr><th>STT</th><th>Email Address</th></tr>";
            $i=1;
            foreach($emails as $email){
                echo "<tr><td width='50'>$i</td><td>$email</td></tr>";
                $i++;
            }
            echo "</table>";
        } else echo "<p>Không tìm thấy email nào.</p>";

        // 3. Bảng Số điện thoại
        echo "<h3>Số điện thoại tìm thấy <span class='count'>(".count($phones).")</span></h3>";
        if(count($phones) > 0){
            echo "<table><tr><th>STT</th><th>Phone Number</th></tr>";
            $i=1;
            foreach($phones as $phone){
                // Lọc bớt rác: SĐT phải dài ít nhất 10 ký tự
                if(strlen(trim($phone)) >= 10) {
                    echo "<tr><td width='50'>$i</td><td>$phone</td></tr>";
                    $i++;
                }
            }
            echo "</table>";
        } else echo "<p>Không tìm thấy số điện thoại nào.</p>";

    } else {
        echo "<p style='color:red'>Không thể đọc nội dung trang web này (Có thể do chặn bot).</p>";
    }
}
?>

</body>
</html>