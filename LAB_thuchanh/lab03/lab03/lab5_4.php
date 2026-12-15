<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Bài 5.4 - Vẽ hình chữ nhật rỗng</title>
<style>
    /* Dùng thẻ <pre> (preformatted text) 
      để trình duyệt giữ nguyên định dạng 
      khoảng trắng và xuống dòng của chúng ta.
    */
    pre {
        font-family: 'Courier New', Courier, monospace;
        font-size: 1.2em;
        line-height: 1.0;
        border: 1px solid #eee;
        padding: 10px;
        background: #f9f9f9;
        display: inline-block; /* Giúp viền bo sát nội dung */
    }
</style>
</head>

<body>
    <h2>5.4 Viết hàm xuất ra hình chữ nhật rỗng</h2>
    
    <?php
    /**
     * Hàm vẽ hình chữ nhật rỗng.
     * $d: Chiều dài (số cột)
     * $r: Chiều rộng (số hàng)
     */
    function veHinhChuNhatRong($d, $r) {
        // Bắt đầu thẻ <pre> để bảo toàn khoảng trắng và ngắt dòng
        echo "<pre>";
        
        // Vòng lặp ngoài: lặp qua các HÀNG ($i)
        // $i chạy từ 1 đến $r (chiều rộng)
        for ($i = 1; $i <= $r; $i++) {
            
            // Vòng lặp trong: lặp qua các CỘT ($j)
            // $j chạy từ 1 đến $d (chiều dài)
            for ($j = 1; $j <= $d; $j++) {
                
                // --- ĐIỀU KIỆN CỐT LÕI ---
                // In ra "*" nếu:
                // 1. $i == 1        (là hàng đầu tiên - viền trên)
                // 2. $i == $r       (là hàng cuối cùng - viền dưới)
                // 3. $j == 1        (là cột đầu tiên - viền trái)
                // 4. $j == $d       (là cột cuối cùng - viền phải)
                if ($i == 1 || $i == $r || $j == 1 || $j == $d) {
                    echo "* "; // In dấu * và một khoảng trắng (để các cột giãn ra)
                } else {
                    // Nếu không phải viền, in ra 2 khoảng trắng
                    // (1 cho ký tự rỗng, 1 cho khoảng trắng định dạng)
                    echo "  "; 
                }
            }
            
            // Kết thúc một hàng (vòng lặp $j), in ký tự xuống dòng
            echo "\n";
        }
        
        // Kết thúc thẻ </pre>
        echo "</pre>";
    }

    // --- Phần thực thi và kiểm tra ---
    
    echo "<h3>Ví dụ: d=6, r=4 (như hình)</h3>";
    veHinhChuNhatRong(6, 4);

    echo "<hr>";
    
    echo "<h3>Ví dụ: d=12, r=5</h3>";
    veHinhChuNhatRong(12, 5);
    
    ?>

</body>
</html>