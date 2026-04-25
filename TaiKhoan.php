<?php

class TaiKhoan {
    // Thuộc tính private: Chỉ có thể truy cập và thay đổi từ bên trong lớp
    private $matKhau;

    // Phương thức public để gán giá trị cho $matKhau một cách an toàn
    public function setMatKhau($newPass) {
        if (strlen($newPass) >= 6) {
            $this->matKhau = $newPass;
            echo "Cập nhật mật khẩu thành công!<br>\n";
        } else {
            echo "Lỗi: Mật khẩu phải có ít nhất 6 ký tự!<br>\n";
        }
    }
}

$tk = new TaiKhoan();

// 1. Thử gán mật khẩu ngắn (Sẽ báo lỗi do kiểm tra trong hàm setMatKhau)
echo "<b>Thử gán mật khẩu '12345':</b><br>\n";
$tk->setMatKhau("12345");

// 2. Thử gán mật khẩu hợp lệ
echo "<br><b>Thử gán mật khẩu 'secret123':</b><br>\n";
$tk->setMatKhau("secret123");

// 3. Thử truy cập trực tiếp vào thuộc tính private
echo "<br><b>Thử truy cập trực tiếp \$tk->matKhau:</b><br>\n";
try {
    // Đoạn code này sẽ ném ra lỗi vì không thể truy cập thuộc tính private từ bên ngoài
    echo $tk->matKhau;
} catch (Error $e) {
    echo "<i>Lỗi bắt được: " . $e->getMessage() . "</i><br>\n";
}

// Lưu ý: Nếu không dùng try-catch, dòng "echo $tk->matKhau;" sẽ gây ra Fatal Error: 
// Uncaught Error: Cannot access private property TaiKhoan::$matKhau và dừng chương trình.

?>
