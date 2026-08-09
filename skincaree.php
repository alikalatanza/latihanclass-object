<?php

class skincare {
    public $merk;
    public $nama;
    public $kategori;
    public $fungsi;
    public $ukuran;
    public $harga;

    public function __construct($merk, $nama, $kategori, $fungsi, $ukuran, $harga) {
        $this->merk = $merk;
        $this->nama = $nama;
        $this->kategori = $kategori;
        $this->fungsi = $fungsi;
        $this->ukuran = $ukuran;
        $this->harga = $harga;
    }

    public function produkSkincare() {
        echo "Produk dari $this->merk, bernama $this->nama menghadirkan_$this->kategori yang fungsinya untuk $this->fungsi, memiliki ukuran $this->ukuran dengan kisaran harga sekitar $this->harga. <br><br>";
}
    }

$skincare1 = new skincare("La Roche Posay", "Cicaplast Baume B5+", "Moisturizer", "menenangkan kemerahan, merawat kulit yang mengalami iritasi", "40 ml", 220000);
$skincare1->produkSkincare();

$skincare2 = new skincare("Beauty Of Joseon", "Dynssty Cream", "Moisturizer", "merawat skin barrier, serta menyeimbangkan kadar air-minyak sekaligus merawat skin barrier", "50 ml", 221000);
$skincare2->produkSkincare();

$skincare4 = new skincare("Skin1004", "Hyalu-Cica Wster-Fit Sun Serum", "Sunscreen", "melindungi kulit dari sinar UV DENGAN SPF50+ PA++++, sekaligus memberikan kelembapan intensif", "50 ml", 150000);
$skincare4->produkSkincare();

$skincare5 = new skincare("Innisfree", "Vitamin C Green Tea Enzyme Brightening Serum", "Serum", "mencerahkan warna kulit kusam sekaligus menghaluskan tekstur yang kasar", "50 ml", 365000);
$skincare5->produkSkincare();

$skincare6 = new skincare("Anua", "Heartleaf 77% Soothing Toner", "Face Toner", "merawat skin barrier, serta menyeimbangkan kadar air-minyak sekaligus merawat skin barrier", "50 ml", 221000);
$skincare6->produkSkincare();

?>