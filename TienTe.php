<?php

class TienTe {
    // Khai báo phương thức tĩnh (static method)
    // Phương thức này thực hiện một chức năng độc lập, không phụ thuộc vào dữ liệu của một đối tượng cụ thể
    public static function formatVND($soTien) {
        // Sử dụng number_format để định dạng số, phân cách phần nghìn bằng dấu chấm
        $soTienDaFormat = number_format($soTien, 0, ',', '.');
        return $soTienDaFormat . " VND";
    }
}

// === VÍ DỤ MINH HỌA ===
echo "<b>Sử dụng phương thức tĩnh:</b><br><br>\n";

// Gọi trực tiếp phương thức tĩnh từ tên lớp bằng toán tử ::
// Không cần dùng từ khóa 'new' để tạo đối tượng
echo "Số tiền 1.000.000 được định dạng: " . TienTe::formatVND(1000000) . "<br>\n";
echo "Số tiền 50.500 được định dạng: " . TienTe::formatVND(50500) . "<br>\n";
echo "Số tiền 24500000 được định dạng: " . TienTe::formatVND(24500000) . "<br>\n";

?>
