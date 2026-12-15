<?php
class News extends Db
{
    // Thuộc tính kích thước trang (số tin trên 1 trang)
    public $pageSize = 5;

    /**
     * Hàm lấy danh sách tin tức có phân trang
     * @param int $page: Trang hiện tại
     */
    public function getAll($page = 1)
    {
        // Tính vị trí bắt đầu (offset)
        $start = ($page - 1) * $this->pageSize;
        
        // Câu lệnh SQL lấy tin tức (giả sử bảng tên là 'news')
        $sql = "SELECT * FROM news LIMIT $start, " . $this->pageSize;
        
        return $this->exeQuery($sql);
    }

    /**
     * Hàm lấy chi tiết một tin tức
     * @param int $id: ID của tin
     */
    public function getDetail($id)
    {
        $sql = "SELECT * FROM news WHERE id = '$id' ";
        $data = $this->exeQuery($sql);
        
        // Vì exeQuery trả về mảng danh sách, ta chỉ cần lấy phần tử đầu tiên
        if (count($data) > 0) {
            return $data[0];
        } else {
            return null; // Không tìm thấy
        }
    }

    /**
     * Hàm phụ trợ: Đếm tổng số tin (để vẽ thanh phân trang)
     */
    public function countAll()
    {
        $sql = "SELECT count(*) as total FROM news";
        $result = $this->exeQuery($sql);
        return isset($result[0]['total']) ? $result[0]['total'] : 0;
    }
}
?>