<?php
// Hàm lấy dữ liệu POST an toàn
function postIndex($index, $value="") {
    if (!isset($_POST[$index])) return $value;
    return $_POST[$index];
}

$ten = postIndex("ten");
$gt  = postIndex("gt");
$arrImg = array("image/png", "image/jpeg", "image/bmp", "image/gif");

// Biến chứa thông báo lỗi chung
$err = "";
// Biến chứa danh sách các hình ảnh upload thành công để hiển thị
$uploaded_images = []; 

// --- KIỂM TRA DỮ LIỆU CƠ BẢN ---
if ($ten == "") $err .= "Phải nhập tên <br>";

// --- XỬ LÝ UPLOAD NHIỀU FILE ---
// Kiểm tra xem có file nào được gửi lên không
if (isset($_FILES['hinh'])) {
    
    // Đếm tổng số file được gửi lên
    $total_files = count($_FILES['hinh']['name']);

    // Duyệt qua từng file
    for ($i = 0; $i < $total_files; $i++) {
        
        // Lấy thông tin của file thứ $i
        $fileName = $_FILES['hinh']['name'][$i];
        $fileTmp  = $_FILES['hinh']['tmp_name'][$i];
        $fileType = $_FILES['hinh']['type'][$i];
        $fileError = $_FILES['hinh']['error'][$i];

        // Bỏ qua nếu file rỗng (trường hợp người dùng không chọn file nào)
        if ($fileName == "") continue;

        // 1. Kiểm tra lỗi upload từ hệ thống
        if ($fileError > 0) {
            $err .= "File <b>$fileName</b> bị lỗi upload.<br>";
            continue; // Bỏ qua file này, chuyển sang file tiếp theo
        }

        // 2. Kiểm tra định dạng file
        if (!in_array($fileType, $arrImg)) {
            $err .= "File <b>$fileName</b> không phải là hình ảnh hợp lệ.<br>";
            continue;
        }

        // 3. Tiến hành di chuyển file
        // Tạo thư mục 'image' nếu chưa có (để tránh lỗi)
        if (!file_exists('image')) {
            mkdir('image', 0777, true);
        }

        // Lưu ý: Nên xử lý trùng tên file (ở đây mình giữ nguyên tên gốc để đơn giản)
        $destination = "image/" . $fileName;
        
        if (move_uploaded_file($fileTmp, $destination)) {
            // Nếu upload thành công, lưu tên file vào mảng để lát nữa hiển thị
            $uploaded_images[] = $fileName;
        } else {
            $err .= "Không thể lưu file <b>$fileName</b>.<br>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Kết quả Upload</title>
</head>
<body>
    <?php
    // Nếu có lỗi thì in lỗi
    if ($err != "") {
        echo "<div style='color:red; background:#ffeeee; padding:10px; border:1px solid red;'>$err</div>";
    }
    
    // Hiển thị lời chào (nếu đã nhập tên)
    if ($ten != "") {
        if ($gt == "1") echo "<h3>Chào Anh: $ten</h3>";
        else echo "<h3>Chào Chị: $ten</h3>";
    }
    
    echo "<hr>";

    // Hiển thị danh sách hình ảnh đã upload thành công
    if (!empty($uploaded_images)) {
        echo "<p>Các hình ảnh đã được upload:</p>";
        foreach ($uploaded_images as $imgName) {
            echo "<img src='image/$imgName' width='150' style='margin:5px; border:1px solid #ccc;'>";
        }
    } else {
        echo "<p>Chưa có hình ảnh nào được upload thành công.</p>";
    }
    ?>
    
    <p><a href="1.php">Tiếp tục</a></p>
</body>
</html>