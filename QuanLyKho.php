<?php

// 1. TRAIT: Dùng để tái sử dụng mã nguồn (Ghi log) ở nhiều lớp độc lập khác nhau
trait ProductLogger {
    public function log($msg) {
        // Lấy thời gian hiện tại để ghi log
        $time = date('Y-m-d H:i:s');
        echo "<i>[LOG - {$time}]: {$msg}</i><br>\n";
    }
}

// 2. INTERFACES: Quy định các hành vi bắt buộc (Bản hợp đồng)
interface IDiscount {
    public function applyDiscount($percent);
}

interface ITaxable {
    public function getPriceWithTax();
}

// 3. ABSTRACT CLASS: Khung mẫu cơ bản cho mọi sản phẩm
abstract class BaseProduct {
    protected $name;
    protected $quantity;
    
    // Thuộc tính tĩnh (Static) để theo dõi tổng giá trị của TOÀN BỘ kho hàng
    protected static $totalInventoryValue = 0;

    public function __construct($name, $quantity) {
        $this->name = $name;
        $this->quantity = $quantity;
    }

    // Phương thức tĩnh để lấy tổng giá trị kho hàng
    public static function getTotalInventoryValue() {
        return self::$totalInventoryValue;
    }

    // Yêu cầu các lớp con phải tự tính tổng giá trị của riêng nó
    abstract public function getTotalValue();
}

// 4. CLASS LAPTOP: Kế thừa BaseProduct, sử dụng Trait và thực thi Interfaces
class Laptop extends BaseProduct implements IDiscount, ITaxable {
    // Nhúng Trait ghi log vào lớp này
    use ProductLogger;

    private $price; // Giá gốc 1 sản phẩm
    private $taxRate = 0.1; // Thuế VAT 10%

    public function __construct($name, $quantity, $price) {
        // Gọi hàm tạo của lớp cha (BaseProduct)
        parent::__construct($name, $quantity);
        $this->price = $price;
        
        // Cập nhật tổng giá trị kho hàng chung
        self::$totalInventoryValue += $this->getTotalValue();
        
        // Ghi log tự động
        $this->log("Đã nhập kho: {$this->quantity} chiếc {$this->name}.");
    }

    // Thực thi phương thức abstract của BaseProduct
    public function getTotalValue() {
        return $this->price * $this->quantity;
    }

    // Thực thi Interface IDiscount
    public function applyDiscount($percent) {
        // Sử dụng Exception để kiểm soát lỗi dữ liệu
        if ($percent < 0 || $percent > 100) {
            throw new Exception("Lỗi: Mức giảm giá {$percent}% không hợp lệ!");
        }
        
        $discountAmount = $this->price * ($percent / 100);
        $this->price -= $discountAmount;
        
        // Vì giá thay đổi, cần tính toán lại tổng kho chung (đơn giản hóa trong ví dụ này)
        // ... (Trong thực tế sẽ cần phức tạp hơn, ở đây ta chỉ ghi log)
        $this->log("Đã áp dụng giảm giá {$percent}% cho {$this->name}. Giá mới: " . number_format($this->price) . " VNĐ");
    }

    // Thực thi Interface ITaxable
    public function getPriceWithTax() {
        return $this->price + ($this->price * $this->taxRate);
    }

    // 5. MAGIC METHOD: Chuẩn hóa dữ liệu đầu ra khi in trực tiếp đối tượng (echo $obj)
    public function __toString() {
        $giaSauThue = number_format($this->getPriceWithTax());
        return "<b>Sản phẩm:</b> {$this->name} | <b>SL:</b> {$this->quantity} | <b>Giá (đã VAT):</b> {$giaSauThue} VNĐ<br>\n";
    }
}

// === VÍ DỤ MINH HỌA HỆ THỐNG ===
echo "<h2 style='color:blue'>HỆ THỐNG QUẢN LÝ KHO HÀNG ĐIỆN TỬ</h2>";

try {
    // Khởi tạo sản phẩm (Tự động ghi log)
    echo "<b>--- Nhập kho ---</b><br>\n";
    $macbook = new Laptop("MacBook Pro M3", 10, 40000000);
    $dell = new Laptop("Dell XPS 15", 5, 35000000);

    echo "<br><b>--- Thông tin sản phẩm (Magic Method __toString) ---</b><br>\n";
    // Nhờ có __toString, ta có thể echo trực tiếp đối tượng
    echo $macbook; 
    echo $dell;

    echo "<br><b>--- Quản lý Khuyến mãi ---</b><br>\n";
    $macbook->applyDiscount(5); // Giảm 5%
    
    // Thử áp dụng mức giảm giá sai để kiểm tra Exception
    // $dell->applyDiscount(150); // Mở comment dòng này để xem lỗi Exception

    echo "<br><b>--- Báo cáo Kho hàng chung (Static Property) ---</b><br>\n";
    // Truy cập trực tiếp từ tên Lớp (BaseProduct)
    $tongKho = number_format(BaseProduct::getTotalInventoryValue());
    echo "<span style='color:green; font-weight:bold'>=> TỔNG GIÁ TRỊ TÀI SẢN TRONG KHO (Lúc nhập): {$tongKho} VNĐ</span><br>\n";

} catch (Exception $e) {
    echo "<span style='color:red'><b>Hệ thống phát hiện lỗi:</b> " . $e->getMessage() . "</span><br>\n";
}

?>
