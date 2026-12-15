<?php
// Hàm showArray từ lab4_3
function showArray($arr)
{
    foreach($arr as $k=>$v)
    {
        // Thêm [key] => value để dễ nhìn hơn
        echo "<br> [<b>$k</b>] => $v ";	
    }	
}

// Mảng gốc
$a = array(6, 2, 7, 8, 5); 
$b = array("a"=>4, "b"=>2, "c"=>3, "d"=>8);

echo "<h2>Vận dụng 4.3: Sắp xếp giảm dần</h2>";

echo "<b>Mảng \$a ban đầu:</b>";
showArray($a);
echo "<br>";

echo "<b>Mảng \$b ban đầu:</b>";
showArray($b);
echo "<hr>";

// --- Bắt đầu phần vận dụng ---

echo "<h3>1. Dùng rsort() - Sắp xếp \$a giảm dần (mất key)</h3>";
$a1 = $a; // Tạo bản sao để không ảnh hưởng mảng gốc
rsort($a1);
echo "Mảng \$a sau khi dùng rsort:";
showArray($a1);

echo "<hr>";

echo "<h3>2. Dùng arsort() - Sắp xếp \$b giảm dần theo GIÁ TRỊ (giữ key)</h3>";
$b1 = $b; // Tạo bản sao
arsort($b1);
echo "Mảng \$b sau khi dùng arsort:";
showArray($b1);

echo "<hr>";

// --- Bổ sung: Sắp xếp giảm dần theo KEY ---
echo "<h3>Bổ sung: Dùng krsort() - Sắp xếp \$b giảm dần theo KEY</h3>";
$b2 = $b; // Tạo bản sao
krsort($b2);
echo "Mảng \$b sau khi dùng krsort:";
showArray($b2);

?>