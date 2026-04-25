<?php

class HinhTron {
    // Khai báo hằng số PI (giá trị không thể thay đổi)
    const PI = 3.14;

    // Phương thức tính diện tích hình tròn
    public function tinhDienTich($banKinh) {
        // Sử dụng từ khóa self:: để truy cập hằng số trong cùng một lớp
        return self::PI * $banKinh * $banKinh;
    }
}

// === VÍ DỤ MINH HỌA ===

// 1. Truy cập hằng số trực tiếp từ bên ngoài lớp (không cần khởi tạo đối tượng)
echo "<b>1. Truy cập hằng số PI từ bên ngoài lớp:</b><br>\n";
echo "Giá trị của HinhTron::PI là: " . HinhTron::PI . "<br><br>\n";

// 2. Khởi tạo đối tượng và gọi hàm tính diện tích
echo "<b>2. Tính diện tích hình tròn:</b><br>\n";
$ht = new HinhTron();

$banKinh1 = 5;
$dienTich1 = $ht->tinhDienTich($banKinh1);
echo "Diện tích hình tròn có bán kính {$banKinh1} là: " . $dienTich1 . "<br>\n";

$banKinh2 = 10;
$dienTich2 = $ht->tinhDienTich($banKinh2);
echo "Diện tích hình tròn có bán kính {$banKinh2} là: " . $dienTich2 . "<br>\n";

?>
