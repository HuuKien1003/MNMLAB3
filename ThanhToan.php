<?php

// Khai báo Interface (Giao diện / Bản hợp đồng)
// Tất cả các phương thức trong interface bắt buộc phải là public và không có phần thân hàm.
interface ThanhToan {
    public function pay($amount);
}

// Lớp ChuyenKhoan ký "hợp đồng" (implements) với ThanhToan
class ChuyenKhoan implements ThanhToan {
    // Bắt buộc phải viết code cho hàm pay()
    public function pay($amount) {
        echo "Đã thanh toán " . number_format($amount) . " VNĐ qua Chuyển khoản Ngân hàng.<br>\n";
    }
}

// Lớp TheTinDung ký "hợp đồng" (implements) với ThanhToan
class TheTinDung implements ThanhToan {
    // Bắt buộc phải viết code cho hàm pay()
    public function pay($amount) {
        echo "Đã thanh toán " . number_format($amount) . " VNĐ bằng Thẻ Tín Dụng (Credit Card).<br>\n";
    }
}

// Lớp ViDienTu ký "hợp đồng" (implements) với ThanhToan
class ViDienTu implements ThanhToan {
    public function pay($amount) {
        echo "Đã thanh toán " . number_format($amount) . " VNĐ qua Ví điện tử MoMo.<br>\n";
    }
}

// === VÍ DỤ MINH HỌA ===
echo "<b>Minh họa Interface (Giao diện):</b><br><br>\n";

// Khởi tạo các phương thức thanh toán
$thanhToanBank = new ChuyenKhoan();
$thanhToanThe = new TheTinDung();
$thanhToanMomo = new ViDienTu();

// Thực hiện thanh toán
echo "Khách hàng 1: ";
$thanhToanBank->pay(500000);

echo "Khách hàng 2: ";
$thanhToanThe->pay(1250000);

echo "Khách hàng 3: ";
$thanhToanMomo->pay(50000);

// Tính Đa Hình thông qua Interface
// Bất kể là thanh toán bằng hình thức nào, miễn là nó implements ThanhToan, 
// ta luôn có thể gọi hàm pay().
function xuLyThanhToan(ThanhToan $phuongThuc, $soTien) {
    echo "<br><i>[Hệ thống] Đang xử lý... </i>";
    $phuongThuc->pay($soTien);
}

xuLyThanhToan(new TheTinDung(), 999000);

?>
