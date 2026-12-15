<?php
// ---- PHẦN 1: XỬ LÝ DỮ LIỆU VÀ "STICKY FORM" ----

// 1. Khởi tạo các biến để lưu giá trị, tránh lỗi "undefined"
// Form 1
$f1_x = $f1_y = $f1_z = "";
// Form 2
$f2_x1 = $f2_x_arr = $f2_y = ""; // f2_x_arr cho trường 'x[]'
// Form 3
$f3_ten = $f3_gt = "";
$f3_st = []; // Sở thích là một mảng

// 2. Chỉ xử lý khi form được gửi đi bằng POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Lấy dữ liệu từ POST để làm "sticky"
    // Chúng ta kiểm tra form_id để biết form nào vừa được gửi
    if (isset($_POST['form_id'])) {
        
        $form_id = $_POST['form_id'];
        
        if ($form_id == 'form1') {
            $f1_x = isset($_POST['x']) ? $_POST['x'] : "";
            $f1_y = isset($_POST['y']) ? $_POST['y'] : "";
            $f1_z = isset($_POST['z']) ? $_POST['z'] : "";
        } 
        elseif ($form_id == 'form2') {
            $f2_x1 = isset($_POST['x1']) ? $_POST['x1'] : "";
            // Lấy giá trị đầu tiên của mảng x[] (nếu có)
            $f2_x_arr = isset($_POST['x'][0]) ? $_POST['x'][0] : ""; 
            $f2_y = isset($_POST['y']) ? $_POST['y'] : "";
        } 
        elseif ($form_id == 'form3') {
            $f3_ten = isset($_POST['ten']) ? $_POST['ten'] : "";
            $f3_gt = isset($_POST['gt']) ? $_POST['gt'] : "";
            // Ép kiểu 'st' thành mảng, kể cả khi nó rỗng
            $f3_st = isset($_POST['st']) ? (array)$_POST['st'] : [];
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lab 5.2 - Nâng cao (Sticky Form)</title>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        fieldset { margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; }
        legend { font-weight: bold; color: #005a9c; }
        .result { background: #f0f0f0; padding: 10px; border: 1px solid #ddd; margin-bottom: 15px; }
        code { background: #e0e0e0; padding: 2px 4px; border-radius: 3px; }
    </style>
</head>
<body>

    <h2>Kết quả (REQUEST và POST)</h2>
    <p>In ra 2 mảng <code>$_REQUEST</code> (chứa cả GET/POST) và <code>$_POST</code> (chỉ chứa POST) để so sánh.</p>
    <div class="result">
        <?php
        // 4. Luôn in ra kết quả (demo cả GET và POST)
        echo "<b>REQUEST:</b> ";
        print_r($_REQUEST);
        echo "<br><br><b>POST:</b> ";
        print_r($_POST);
        ?>
    </div>
    
    <hr>

    <a href="?x=1&y=2&z=3">Link 1 (GET)</a><br>
    <a href="?x[]=1&x[]=2&y=3">Link 2 (GET)</a><br>
    <a href="?mod=product&ac=detail&id=1">Link 3 (GET)</a><br>
    <a href="?mod=product&ac=list&name=a&page=2">Link 4 (GET)</a><br>
    
    <hr>

    <form action="" method="post">
        <input type="hidden" name="form_id" value="form1">
        <fieldset>
            <legend>Form 1 (POST)</legend>
            Nhập x: <input type="text" name="x" value="<?php echo htmlspecialchars($f1_x); ?>"><br>
            Nhập y: <input type="text" name="y" value="<?php echo htmlspecialchars($f1_y); ?>"><br>
            Nhập z: <input type="text" name="z" value="<?php echo htmlspecialchars($f1_z); ?>"><br>
            <input type="submit" value="Gửi Form 1">
        </fieldset>
    </form>

    <form action="" method="post">
        <input type="hidden" name="form_id" value="form2">
        <fieldset>
            <legend>Form 2 (POST)</legend>
            Nhập x1: <input type="text" name="x1" value="<?php echo htmlspecialchars($f2_x1); ?>"><br>
            Nhập x[]: <input type="text" name="x[]" value="<?php echo htmlspecialchars($f2_x_arr); ?>"><br>
            Nhập y: <input type="text" name="y" value="<?php echo htmlspecialchars($f2_y); ?>"><br>
            <input type="submit" value="Gửi Form 2">
        </fieldset>
    </form>

    <form action="" method="post">
        <input type="hidden" name="form_id" value="form3">
        <fieldset>
            <legend>Form 3 (POST)</legend>
            Nhập tên: <input type="text" name="ten" value="<?php echo htmlspecialchars($f3_ten); ?>"><br>
            Giới tính:
            <input type="radio" name="gt" value="1" <?php if ($f3_gt == '1') echo 'checked'; ?>> Nam
            <input type="radio" name="gt" value="0" <?php if ($f3_gt == '0') echo 'checked'; ?>> Nữ
            <br>
            Sở Thích:
            <input type="checkbox" name="st[]" value="tt" <?php if (in_array('tt', $f3_st)) echo 'checked'; ?>> Thể Thao
            <input type="checkbox" name="st[]" value="dl" <?php if (in_array('dl', $f3_st)) echo 'checked'; ?>> Du Lịch
            <input type="checkbox" name="st[]" value="game" <?php if (in_array('game', $f3_st)) echo 'checked'; ?>> Game
            <br>
            <input type="submit" value="Gửi Form 3">
        </fieldset>
    </form>

</body>
</html>