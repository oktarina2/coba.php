<?php

class Produk {

    public $judul,
           $penulis,
           $penerbit,
           $harga;
    
    
    private $diskon;
    
   
    protected $tipe;


   
    public function __construct($judul = "judul", $penulis = "penulis", $penerbit = "penerbit", $harga = 0) {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->penerbit = $penerbit;
        $this->harga = $harga;
    }

   
    public function getLabel() {
        return "{$this->penulis}, {$this->penerbit}";
    }

 
    public function getInfoProduk() {
        $str = "{$this->judul} | {$this->getLabel()} (Rp. {$this->harga})";
        return $str;
    }


    public function setDiskon($diskon) {
        $this->diskon = $diskon;
    }

    public function getDiskon() {
        return $this->diskon;
    }

   
    public function getHarga() {
        return $this->harga - ($this->harga * $this->diskon / 100);
    }

}


class Novel extends Produk {
    public $jumlahHalaman;

   
    public function __construct($judul = "judul", $penulis = "penulis", $penerbit = "penerbit", $harga = 0, $jumlahHalaman = 0) {

        parent::__construct($judul, $penulis, $penerbit, $harga);
        $this->jumlahHalaman = $jumlahHalaman;
    }

    public function getInfoProduk() {
        $str = "Novel : " . parent::getInfoProduk() . " - {$this->jumlahHalaman} Halaman.";
        return $str;
    }
}

class Game extends Produk {
    public $waktuMain;

    public function __construct($judul = "judul", $penulis = "penulis", $penerbit = "penerbit", $harga = 0, $waktuMain = 0) {
        parent::__construct($judul, $penulis, $penerbit, $harga);
        $this->waktuMain = $waktuMain;
    }

    public function getInfoProduk() {
        $str = "Game : " . parent::getInfoProduk() . " ~ {$this->waktuMain} Jam.";
        return $str;
    }
}


class CetakInfoProduk {
    public function cetak(Produk $produk) {
        $str = "{$produk->judul} | {$produk->getLabel()} (Rp. {$produk->harga})";
        return $str;
    }
}


class Utility {
    public static function sapaToko() {
        return "Selamat datang di toko kami!";
    }
}

$produk1 = new Novel("aku tak membenci hujan", "Tere Liye", "Gramedia", 70000, 350);
$produk2 = new Game("Uncharted", "Neil Druckmann", "Sony Computer", 250000, 15);

// Tampilkan outputnya
echo Utility::sapaToko(); // Memanggil static method
echo "<br>";
echo $produk1->getInfoProduk();
echo "<br>";
echo $produk2->getInfoProduk();
echo "<hr>";


$produk2->setDiskon(50); 
echo "Harga Game Uncharted Setelah Diskon: Rp. {$produk2->getHarga()}";
echo "<br>";


?>