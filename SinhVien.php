<?php

class SinhVien {
    // Khai báo thuộc tính tĩnh $count, được sử dụng chung cho toàn bộ các đối tượng
    // Khởi tạo giá trị ban đầu là 0
    public static $count = 0;

    // Thuộc tính thông thường để lưu tên sinh viên
    public $tenSV;

    // Hàm tạo (constructor)
    public function __construct($ten = "Chưa có tên") {
        $this->tenSV = $ten;
        
        // Mỗi khi một đối tượng mới được tạo ra bằng từ khóa 'new', hàm tạo sẽ chạy
        // Ta sử dụng self::$count để tăng giá trị đếm lên 1
        self::$count++;
        
        echo "Đã khởi tạo sinh viên: " . $this->tenSV . " (Tổng số hiện tại: " . self::$count . ")<br>\n";
    }
}

// === VÍ DỤ MINH HỌA ===
echo "<b>Trạng thái ban đầu:</b> Tổng số sinh viên = " . SinhVien::$count . "<br><br>\n";

echo "<b>--- Bắt đầu thêm sinh viên ---</b><br>\n";
$sv1 = new SinhVien("Nguyễn Văn A");
$sv2 = new SinhVien("Trần Thị B");
$sv3 = new SinhVien("Lê Văn C");

echo "<br><b>--- Kết quả cuối cùng ---</b><br>\n";
// Truy xuất biến tĩnh trực tiếp từ Lớp (Class) mà không cần thông qua đối tượng cụ thể
echo "Tổng sinh viên đã khởi tạo: " . SinhVien::$count . " người.<br>\n";

?>
