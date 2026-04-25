<?php

class SanPham {
    // 1. Khai báo các thuộc tính ở chế độ private
    private $tenSP;
    private $giaSP;

    // 2. Xây dựng Getter và Setter cho $tenSP
    public function getTenSP() {
        return $this->tenSP;
    }

    public function setTenSP($ten) {
        // Có thể thêm logic kiểm tra tên sản phẩm ở đây (vd: không được rỗng)
        if (!empty($ten)) {
            $this->tenSP = $ten;
        } else {
            echo "Lỗi: Tên sản phẩm không được để trống!<br>\n";
        }
    }

    // 3. Xây dựng Getter và Setter cho $giaSP
    public function getGiaSP() {
        return $this->giaSP;
    }

    public function setGiaSP($gia) {
        // Thêm logic kiểm tra giá trị (vd: giá phải lớn hơn 0)
        if ($gia > 0) {
            $this->giaSP = $gia;
        } else {
            echo "Lỗi: Giá sản phẩm phải lớn hơn 0!<br>\n";
        }
    }
}

// === VÍ DỤ MINH HỌA ===
$sp1 = new SanPham();

echo "<b>--- Thiết lập dữ liệu ---</b><br>\n";
// Thử gán dữ liệu không hợp lệ
$sp1->setTenSP(""); // Sẽ báo lỗi
$sp1->setGiaSP(-50000); // Sẽ báo lỗi

// Gán dữ liệu hợp lệ
$sp1->setTenSP("Laptop Dell XPS 15");
$sp1->setGiaSP(35000000);

echo "<br><b>--- Truy xuất dữ liệu ---</b><br>\n";
// Sử dụng Getter để lấy dữ liệu ra an toàn
echo "Tên sản phẩm: " . $sp1->getTenSP() . "<br>\n";
echo "Giá sản phẩm: " . number_format($sp1->getGiaSP()) . " VNĐ<br>\n";

?>
