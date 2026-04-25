<?php

class Sach {
    public $tenSach;
    public $tacGia;
    public $namXuatBan;

    public function hienThiThongTin() {
        return "Ten sach: " . $this->tenSach . " - Tac gia: " . $this->tacGia;
    }

    public function capNhatNamXB($nam) {
        $this->namXuatBan = $nam;
    }
}
$sach1 = new Sach();
$sach1->tenSach = "Lap trinh PHP";
$sach1->tacGia = "Ho Le Huu Kien";
$sach1->namXuatBan = 2023;

$sach2 = new Sach();
$sach2->tenSach = "Co so du lieu";
$sach2->tacGia = "Ho Huu Hoang";
$sach2->namXuatBan = 2022;
echo $sach1->hienThiThongTin() . "<br>\n";
echo $sach2->hienThiThongTin() . "<br>\n";
echo "Nam XB cu cua sach1: " . $sach1->namXuatBan . "<br>\n";
$sach1->capNhatNamXB(2024);
echo "Nam XB moi cua sach1: " . $sach1->namXuatBan . "<br>\n";
