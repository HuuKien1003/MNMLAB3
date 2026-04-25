<?php

class Math {
    // Phương thức Magic __call sẽ tự động được kích hoạt (trigger)
    // khi người dùng cố gắng gọi một phương thức KHÔNG TỒN TẠI trong lớp.
    // $name: Tên phương thức được gọi (ví dụ: 'tong')
    // $args: Mảng chứa tất cả các tham số truyền vào phương thức đó
    public function __call($name, $args) {
        // Kiểm tra nếu tên hàm được gọi là 'tong'
        if ($name == 'tong') {
            $sum = 0;
            // Duyệt qua tất cả các tham số trong mảng $args và cộng dồn lại
            foreach ($args as $value) {
                $sum += $value;
            }
            return $sum;
        }
        
        // Nếu gọi các hàm khác không được hỗ trợ
        echo "Lỗi: Phương thức '{$name}' không tồn tại!<br>\n";
        return null;
    }
}

// === VÍ DỤ MINH HỌA ===
echo "<b>Minh họa Nạp chồng phương thức (Overloading) bằng __call:</b><br><br>\n";

$m = new Math();

// Gọi phương thức 'tong' với 2 tham số
$ketQua1 = $m->tong(1, 2); 
echo "Kết quả của m->tong(1, 2) là: " . $ketQua1 . "<br>\n";

// Gọi phương thức 'tong' với 4 tham số
$ketQua2 = $m->tong(1, 2, 3, 4); 
echo "Kết quả của m->tong(1, 2, 3, 4) là: " . $ketQua2 . "<br>\n";

// Gọi một hàm có số lượng tham số tùy ý
$ketQua3 = $m->tong(10, 20, 30, 40, 50);
echo "Kết quả của m->tong(10, 20, 30, 40, 50) là: " . $ketQua3 . "<br>\n";

// Thử gọi một hàm không được xử lý trong __call
echo "<br>Thử gọi hàm không tồn tại:<br>\n";
$m->hieu(10, 5);

?>
