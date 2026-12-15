<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Lab 5.2 - Quét tin RSS (Bất tử)</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f0f2f5; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 20px; }
        
        .control-panel { background: #ecf0f1; padding: 20px; text-align: center; border-radius: 8px; margin-bottom: 20px; }
        select { padding: 10px; font-size: 16px; border: 1px solid #bdc3c7; border-radius: 4px; min-width: 220px; }
        input[type="submit"] { padding: 10px 25px; font-size: 16px; background: #2980b9; color: white; border: none; cursor: pointer; border-radius: 4px; transition: 0.3s; }
        input[type="submit"]:hover { background: #3498db; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ecf0f1; padding: 12px; text-align: left; }
        th { background-color: #34495e; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        
        .tag { display: inline-block; padding: 4px 8px; border-radius: 4px; color: white; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Công cụ Quét tin tức (Qua kênh RSS)</h2>
    
    <div class="control-panel">
        <form method="post">
            <label><b>Chọn nguồn báo:</b> </label>
            <select name="source">
                <option value="dantri" <?php if(isset($_POST['source']) && $_POST['source']=='dantri') echo 'selected'; ?>>Dân Trí</option>
                <option value="vietnamnet" <?php if(isset($_POST['source']) && $_POST['source']=='vietnamnet') echo 'selected'; ?>>VietnamNet</option>
                <option value="zing" <?php if(isset($_POST['source']) && $_POST['source']=='zing') echo 'selected'; ?>>Znews (Zing)</option>
            </select>
            <input type="submit" name="btnScan" value="Lấy tin ngay">
        </form>
    </div>

    <?php
    // Vẫn dùng cURL để kết nối ổn định
    function getWebContent($url) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)'); // Giả danh GoogleBot
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $data = curl_exec($ch);
        curl_close($ch);
        return $data;
    }

    if (isset($_POST['btnScan'])) {
        $source = $_POST['source'];
        $url = "";
        $site_name = "";
        $color = "";

        // --- CHIẾN THUẬT MỚI: DÙNG LINK RSS (KHÔNG BAO GIỜ BỊ CHẶN) ---
        switch ($source) {
            case 'dantri':
                $site_name = "Dân Trí";
                $url = "https://dantri.com.vn/rss/xa-hoi.rss"; // Link RSS
                $color = "#27ae60";
                break;

            case 'vietnamnet':
                $site_name = "VietnamNet";
                $url = "https://vietnamnet.vn/rss/xa-hoi.rss"; // Link RSS
                $color = "#c0392b";
                break;

            case 'zing':
                $site_name = "Znews";
                $url = "https://znews.vn/rss/xa-hoi.rss"; // Link RSS
                $color = "#8e44ad";
                break;
        }

        echo "<p>Đang lấy dữ liệu từ RSS Feed: <b>$url</b> ...</p>";
        $content = getWebContent($url);

        if ($content) {
            // Regex cho RSS đơn giản hơn nhiều: Tìm thẻ <title> nằm trong <item>
            // RSS cấu trúc: <item> <title>...</title> ... </item>
            $pattern = '/<item>.*?<title>(.*?)<\/title>/ims';
            
            preg_match_all($pattern, $content, $matches);
            $titles = isset($matches[1]) ? $matches[1] : [];

            if (count($titles) > 0) {
                echo "<table>";
                echo "<tr><th width='50'>STT</th><th>Tiêu đề tin ($site_name)</th></tr>";
                $i = 1;
                foreach ($titles as $title) {
                    // Dữ liệu RSS thường được bọc trong <![CDATA[ ... ]]> nên cần lọc kỹ
                    $clean = $title;
                    $clean = str_replace('<![CDATA[', '', $clean); // Bỏ thẻ CDATA mở
                    $clean = str_replace(']]>', '', $clean);       // Bỏ thẻ CDATA đóng
                    $clean = trim(strip_tags(html_entity_decode($clean)));
                    
                    if ($clean != "") {
                        echo "<tr>";
                        echo "<td align='center'>$i</td>";
                        echo "<td><span class='tag' style='background:$color'>$source</span> <b>$clean</b></td>";
                        echo "</tr>";
                        $i++;
                    }
                    if ($i > 15) break;
                }
                echo "</table>";
            } else {
                echo "<h3 style='color:red'>Lỗi phân tích RSS!</h3>";
                // Debug nếu cần
                echo "<textarea style='width:100%; height:100px'>".htmlspecialchars(substr($content, 0, 500))."</textarea>";
            }
        } else {
            echo "<p style='color:red'>Lỗi kết nối Internet.</p>";
        }
    }
    ?>
</div>
</body>
</html>