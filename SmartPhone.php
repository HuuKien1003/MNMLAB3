<?php

// Interface thứ nhất: Khả năng chụp ảnh
interface ChupAnh {
    public function takePhoto();
}

// Interface thứ hai: Khả năng lướt web
interface Internet {
    public function browseWeb();
}

// Lớp SmartPhone thực thi ĐỒNG THỜI cả 2 interface (Đa kế thừa thông qua interface)
// PHP không cho phép 1 lớp kế thừa (extends) nhiều lớp cha, 
// nhưng cho phép thực thi (implements) nhiều interface cùng lúc, phân tách bằng dấu phẩy.
class SmartPhone implements ChupAnh, Internet {
    private $tenMay;

    public function __construct($ten) {
        $this->tenMay = $ten;
    }

    // Bắt buộc phải triển khai hàm của interface ChupAnh
    public function takePhoto() {
        echo "Chiếc {$this->tenMay} đang chụp một bức ảnh sắc nét!<br>\n";
    }

    // Bắt buộc phải triển khai hàm của interface Internet
    public function browseWeb() {
        echo "Chiếc {$this->tenMay} đang lướt web đọc tin tức mượt mà!<br>\n";
    }
}

// === VÍ DỤ MINH HỌA ===
echo "<b>Minh họa Đa Kế Thừa với Interface:</b><br><br>\n";

// Khởi tạo đối tượng SmartPhone
$iphone = new SmartPhone("iPhone 15 Pro Max");

// Sử dụng các chức năng (hành vi) đã được quy định trong các interface
$iphone->takePhoto();
$iphone->browseWeb();

?>
