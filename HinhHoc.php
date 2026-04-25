<?php

// Khai báo lớp trừu tượng (Abstract Class)
// Lớp này đóng vai trò như một "bản vẽ kỹ thuật" hoặc "khung mẫu" chung
abstract class HinhHoc {
    // Phương thức trừu tượng: Chỉ khai báo tên hàm, KHÔNG CÓ phần thân hàm { ... }
    // Bắt buộc tất cả các lớp con kế thừa phải tự viết logic cho hàm này
    abstract public function tinhDienTich();
}

// Lớp con 1: Hình Vuông
class HinhVuong extends HinhHoc {
    private $canh;

    public function __construct($canh) {
        $this->canh = $canh;
    }

    // Bắt buộc phải triển khai (Implement) hàm tinhDienTich()
    // Nếu quên không khai báo hàm này, PHP sẽ báo lỗi Fatal Error
    public function tinhDienTich() {
        return $this->canh * $this->canh;
    }
}

// Lớp con 2: Hình Chữ Nhật
class HinhChuNhat extends HinhHoc {
    private $chieuDai;
    private $chieuRong;

    public function __construct($chieuDai, $chieuRong) {
        $this->chieuDai = $chieuDai;
        $this->chieuRong = $chieuRong;
    }

    // Tương tự, bắt buộc phải triển khai hàm tinhDienTich()
    public function tinhDienTich() {
        return $this->chieuDai * $this->chieuRong;
    }
}

// === VÍ DỤ MINH HỌA ===
echo "<b>Minh họa Lớp Trừu Tượng (Abstract Class):</b><br><br>\n";

// KHÔNG THỂ KHỞI TẠO ĐỐI TƯỢNG TỪ LỚP ABSTRACT
// $hinh = new HinhHoc(); // <-- Sẽ báo lỗi Fatal Error: Cannot instantiate abstract class HinhHoc

// Khởi tạo và tính diện tích Hình Vuông
$hv = new HinhVuong(5);
echo "Diện tích hình vuông (cạnh 5): " . $hv->tinhDienTich() . "<br>\n";

// Khởi tạo và tính diện tích Hình Chữ Nhật
$hcn = new HinhChuNhat(4, 6);
echo "Diện tích hình chữ nhật (4 x 6): " . $hcn->tinhDienTich() . "<br>\n";

?>
