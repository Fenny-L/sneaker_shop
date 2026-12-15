<?php
$db = new Db();

// --- MẢNG TRẠNG THÁI ĐỂ HIỂN THỊ ---
$status_map = [
    0 => ["text" => "Mới đặt", "color" => "blue", "bg" => "#e7f1ff"],
    1 => ["text" => "Đang xử lý", "color" => "#ff9800", "bg" => "#fff3e0"],
    2 => ["text" => "Đã hoàn thành", "color" => "green", "bg" => "#e8f5e9"],
    3 => ["text" => "Đã hủy", "color" => "red", "bg" => "#ffebee"]
];

// =================================================================================
// XỬ LÝ DATABASE (CẬP NHẬT TRẠNG THÁI & XÓA)
// =================================================================================

// 1. Cập nhật trạng thái nhanh
if (isset($_GET['action']) && $_GET['action'] == 'update_status') {
    $oid = $_GET['id'];
    $new_status = $_GET['status_val'];
    
    $sql = "UPDATE `order` SET status = ? WHERE order_id = ?";
    $db->updateQuery($sql, [$new_status, $oid]);
    
    echo "<script>alert('Cập nhật trạng thái đơn hàng $oid thành công!'); window.location.href='index.php?mod=order&act=listing';</script>";
}

// 2. Xóa đơn hàng
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $oid = $_GET['id'];
    // Xóa đơn hàng (Cascade sẽ tự xóa order_detail nếu DB setup đúng, nếu không phải xóa detail trước)
    // Theo file SQL bạn gửi thì đã có ON DELETE CASCADE, nên chỉ cần xóa bảng order là được.
    $sql = "DELETE FROM `order` WHERE order_id = ?";
    $db->updateQuery($sql, [$oid]);
    
    echo "<script>alert('Đã xóa đơn hàng $oid!'); window.location.href='index.php?mod=order&act=listing';</script>";
}

// =================================================================================
// GIAO DIỆN: CHIA LÀM 2 MÀN HÌNH (CHI TIẾT & DANH SÁCH)
// =================================================================================

// KIỂM TRA: Nếu có yêu cầu xem chi tiết
if (isset($_GET['action']) && $_GET['action'] == 'detail' && isset($_GET['id'])) {
    // === MÀN HÌNH CHI TIẾT ĐƠN HÀNG ===
    $oid = $_GET['id'];
    
    // Lấy thông tin đơn hàng
    $sql_order = "SELECT * FROM `order` WHERE order_id = '$oid'";
    $order_info = $db->selectQuery($sql_order);
    
    if (count($order_info) > 0) {
        $o = $order_info[0];
        
        // Lấy danh sách sản phẩm trong đơn (JOIN với bảng book để lấy tên và hình)
        $sql_detail = "SELECT d.*, b.book_name, b.img 
                       FROM order_detail d 
                       JOIN book b ON d.book_id = b.book_id 
                       WHERE d.order_id = '$oid'";
        $details = $db->selectQuery($sql_detail);
        ?>
        
        <h3>Chi tiết đơn hàng: <?php echo $oid; ?></h3>
        <p><a href="index.php?mod=order&act=listing">&laquo; Quay lại danh sách</a></p>
        
        <div style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; margin-bottom: 20px;">
            <h4>Thông tin khách hàng</h4>
            <p><strong>Người nhận:</strong> <?php echo $o['consignee_name']; ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo $o['consignee_add']; ?></p>
            <p><strong>Điện thoại:</strong> <?php echo $o['consignee_phone']; ?></p>
            <p><strong>Ngày đặt:</strong> <?php echo $o['order_date']; ?></p>
            <p><strong>Email TV:</strong> <?php echo $o['email']; ?></p>
            <p><strong>Trạng thái:</strong> 
                <span style="color: <?php echo $status_map[$o['status']]['color']; ?>; font-weight:bold;">
                    <?php echo $status_map[$o['status']]['text']; ?>
                </span>
            </p>
        </div>

        <h4>Sản phẩm đã mua</h4>
        <table border="1" cellpadding="5" cellspacing="0" width="100%">
            <tr style="background:#eee;">
                <th>Sản phẩm</th>
                <th>Hình ảnh</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
            </tr>
            <?php 
            $total_money = 0;
            foreach ($details as $d): 
                $thanh_tien = $d['quantity'] * $d['price'];
                $total_money += $thanh_tien;
                $imgSrc = "../images/book/" . $d['img'];
            ?>
            <tr>
                <td><?php echo $d['book_name']; ?> (ID: <?php echo $d['book_id']; ?>)</td>
                <td align="center"><img src="<?php echo $imgSrc; ?>" width="40"></td>
                <td align="center"><?php echo $d['quantity']; ?></td>
                <td><?php echo number_format($d['price']); ?> đ</td>
                <td style="font-weight:bold;"><?php echo number_format($thanh_tien); ?> đ</td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4" align="right"><strong>TỔNG TIỀN:</strong></td>
                <td style="color:red; font-size: 16px; font-weight:bold;">
                    <?php echo number_format($total_money); ?> đ
                </td>
            </tr>
        </table>
        
        <?php
    } else {
        echo "<p>Không tìm thấy đơn hàng!</p>";
    }

} else {
    // === MÀN HÌNH DANH SÁCH ĐƠN HÀNG (MẶC ĐỊNH) ===
    
    // Lấy tất cả đơn hàng, sắp xếp mới nhất lên đầu
    $sql = "SELECT * FROM `order` ORDER BY order_date DESC";
    $list_orders = $db->selectQuery($sql);
    ?>

    <h3>Quản lý Đơn hàng (Orders)</h3>
    
    <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; border-color: #ccc;">
        <thead>
            <tr style="background-color: #007bff; color: white;">
                <th>Mã Đơn (ID)</th>
                <th>Khách hàng</th>
                <th>Ngày đặt</th>
                <th>Trạng thái hiện tại</th>
                <th>Cập nhật trạng thái</th>
                <th>Chức năng</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($list_orders)) {
                foreach ($list_orders as $r) {
                    $stt_code = $r['status'];
                    // Lấy màu sắc tương ứng
                    $stt_color = $status_map[$stt_code]['color'];
                    $stt_bg = $status_map[$stt_code]['bg'];
                    ?>
                    <tr style="background-color: <?php echo $stt_bg; ?>;">
                        <td>
                            <strong><?php echo $r['order_id']; ?></strong>
                        </td>
                        <td>
                            <?php echo $r['consignee_name']; ?><br>
                            <small>SDT: <?php echo $r['consignee_phone']; ?></small>
                        </td>
                        <td><?php echo $r['order_date']; ?></td>
                        
                        <td align="center" style="color: <?php echo $stt_color; ?>; font-weight:bold;">
                            <?php echo $status_map[$stt_code]['text']; ?>
                        </td>
                        
                        <td>
                            <form method="get" action="index.php" style="margin:0;">
                                <input type="hidden" name="mod" value="order">
                                <input type="hidden" name="act" value="listing">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="id" value="<?php echo $r['order_id']; ?>">
                                
                                <select name="status_val" onchange="this.form.submit()" style="padding: 2px;">
                                    <?php foreach ($status_map as $key => $val): ?>
                                        <option value="<?php echo $key; ?>" <?php echo ($key == $stt_code) ? 'selected' : ''; ?>>
                                            <?php echo $val['text']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </td>
                        
                        <td align="center">
                            <a href="index.php?mod=order&act=listing&action=detail&id=<?php echo $r['order_id']; ?>" 
                               style="color: blue; text-decoration: underline;">
                                Xem chi tiết
                            </a>
                            <br>
                            <a href="index.php?mod=order&act=listing&action=delete&id=<?php echo $r['order_id']; ?>" 
                               onclick="return confirm('CẢNH BÁO: Bạn có chắc muốn xóa đơn hàng <?php echo $r['order_id']; ?>?');"
                               style="color: red; font-size: 12px;">
                                [Xóa]
                            </a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='6' align='center' style='padding:20px;'>Chưa có đơn hàng nào!</td></tr>";
            }
            ?>
        </tbody>
    </table>
<?php } ?>