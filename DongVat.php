<?php

// Lớp cha (Super Class)
class DongVat {
    public $ten;
    
    // Phương thức mặc định của lớp cha
    public function phatAmThanh() {
        echo $this->ten . " đang phát ra âm thanh không xác định...<br>\n";
    }
}

// Lớp con thứ nhất kế thừa từ lớp cha
class ConCho extends DongVat {
    // Ghi đè (Override)
    public function phatAmThanh() {
        echo $this->ten . " đang sủa: Gâu! Gâu! Gâu!<br>\n";
    }
}

// Lớp con thứ hai kế thừa từ lớp cha
class ConMeo extends DongVat {
    // Ghi đè (Override)
    public function phatAmThanh() {
        echo $this->ten . " đang kêu: Meo... Meo...<br>\n";
    }
}

// === HÀM DEMO TÍNH ĐA HÌNH (POLYMORPHISM) ===
// Hàm này yêu cầu tham số truyền vào phải là một đối tượng thuộc lớp DongVat 
// (hoặc bất kỳ lớp con nào kế thừa từ DongVat).
function animalSound(DongVat $animal) {
    // Hàm này không cần biết chính xác $animal là ConCho hay ConMeo.
    // Nó chỉ cần biết $animal chắc chắn có hàm phatAmThanh().
    $animal->phatAmThanh();
}

// === VÍ DỤ MINH HỌA ===
echo "<b>Minh họa Tính Đa Hình (Polymorphism):</b><br><br>\n";

// Khởi tạo các đối tượng
$cho = new ConCho();
$cho->ten = "Cậu Vàng";

$meo = new ConMeo();
$meo->ten = "Mimi";

$dv = new DongVat();
$dv->ten = "Quái vật";

// Truyền đối tượng vào chung một hàm để xem sự kỳ diệu của Đa Hình
echo "Truyền đối tượng ConCho vào hàm: <br>";
animalSound($cho); 
// In ra: Cậu Vàng đang sủa: Gâu! Gâu! Gâu!

echo "<br>Truyền đối tượng ConMeo vào hàm: <br>";
animalSound($meo); 
// In ra: Mimi đang kêu: Meo... Meo...

echo "<br>Truyền đối tượng DongVat vào hàm: <br>";
animalSound($dv); 
// In ra: Quái vật đang phát ra âm thanh không xác định...

?>
