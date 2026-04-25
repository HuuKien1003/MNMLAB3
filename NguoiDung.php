<?php
class NguoiDung {
    public $tenDangNhap;
    public $email;

    public function __construct($user, $mail) {
        $this->tenDangNhap = $user;
        $this->email = $mail;
        echo "Đối tượng người dùng '" . $this->tenDangNhap . "' đã được tạo thành công!<br>\n";
    }

    public function __destruct() {
        echo "Doi tuong " . $this->tenDangNhap . " da bi huy";
    }
}
$user = new NguoiDung("admin", "admin@gmail.com");
$user = null;

?>
