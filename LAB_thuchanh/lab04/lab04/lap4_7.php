<?php
echo "<h2>Vận dụng 5.3 - Tạo đề thi trắc nghiệm ngẫu nhiên</h2>";

// --- 1. Ngân hàng câu hỏi (mảng $n câu) ---
// Đây là mảng 2 chiều, mỗi phần tử là 1 mảng kết hợp chứa câu hỏi
$ngan_hang_cau_hoi = array(
    // Câu 1
    array(
        'question' => 'Đâu là cú pháp đúng để khởi tạo mảng kết hợp trong PHP?',
        'options' => array(
            'A' => '$a = array[1, 2, 3]',
            'B' => '$a = {"a"=>1, "b"=>2}',
            'C' => '$a = array("a"=>1, "b"=>2)',
            'D' => '$a = new Array(1, 2)'
        )
    ),
    // Câu 2
    array(
        'question' => 'Hàm nào dùng để đếm số phần tử của mảng $arr?',
        'options' => array(
            'A' => 'count($arr)',
            'B' => 'length($arr)',
            'C' => 'size($arr)',
            'D' => 'Cả A và C đều đúng'
        )
    ),
    // Câu 3
    array(
        'question' => 'Lệnh `unset($arr[1])` dùng để làm gì?',
        'options' => array(
            'A' => 'Làm rỗng giá trị của phần tử có key 1',
            'B' => 'Xóa phần tử có key 1 ra khỏi mảng',
            'C' => 'Làm ẩn phần tử có key 1',
            'D' => 'Đặt giá trị của phần tử có key 1 về null'
        )
    ),
    // Câu 4
    array(
        'question' => 'Hàm `array_rand($arr, 2)` trả về gì?',
        'options' => array(
            'A' => 'Một mảng chứa 2 giá trị ngẫu nhiên từ $arr',
            'B' => 'Một mảng chứa 2 khóa (key) ngẫu nhiên từ $arr',
            'C' => 'Một mảng con chứa 2 cặp key-value ngẫu nhiên từ $arr'
        )
    ),
    // Câu 5
    array(
        'question' => 'Vòng lặp nào sau đây dùng để duyệt mảng kết hợp (lấy cả key và value)?',
        'options' => array(
            'A' => 'for ($i = 0; $i < count($arr); $i++)',
            'B' => 'foreach ($arr as $value)',
            'C' => 'foreach ($arr as $key => $value)',
            'D' => 'while($item = $arr)'
        )
    )
);

// --- 2. Cấu hình n và m ---
$n = count($ngan_hang_cau_hoi); // Tổng số câu hỏi (n = 5)
$m = 3;                         // Số câu hỏi muốn lấy ngẫu nhiên

echo "<h3>ĐỀ THI (Lấy ngẫu nhiên $m trong $n câu)</h3>";

// --- 3. Lấy ngẫu nhiên m câu hỏi ---
// Hàm array_rand() trả về một mảng chứa các "key" (chỉ số 0, 1, 2...) ngẫu nhiên
$mang_keys_ngau_nhien = array_rand($ngan_hang_cau_hoi, $m);

/*
Ví dụ: $mang_keys_ngau_nhien có thể là:
Array
(
    [0] => 1
    [1] => 3
    [2] => 4
)
*/

// --- 4. In đề thi ra màn hình ---
echo "<form>";
$stt_cau_hoi = 1; // Biến đếm số thứ tự

// Duyệt qua mảng các "key" ngẫu nhiên
foreach ($mang_keys_ngau_nhien as $key) {
    // Lấy ra câu hỏi đầy đủ từ ngân hàng câu hỏi
    $cau_hoi = $ngan_hang_cau_hoi[$key];
    
    // In câu hỏi
    echo "<div style='margin-bottom: 20px;'>";
    echo "<b>Câu " . $stt_cau_hoi . ": " . $cau_hoi['question'] . "</b>";
    
    // In các đáp án (dùng vòng lặp lồng)
    echo "<ul style='list-style-type: none; padding-left: 20px;'>";
    foreach ($cau_hoi['options'] as $lua_chon => $noi_dung) {
        // Dùng radio button cho đẹp
        echo "<li>";
        echo "<input type='radio' name='cau_$stt_cau_hoi' value='$lua_chon'> ";
        echo $lua_chon . ". " . $noi_dung;
        echo "</li>";
    }
    echo "</ul>";
    echo "</div>";
    
    $stt_cau_hoi++; // Tăng số thứ tự
}

echo "<button type='submit'>Nộp bài</button>";
echo "</form>";

?>