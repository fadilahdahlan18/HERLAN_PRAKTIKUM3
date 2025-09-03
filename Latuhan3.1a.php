<?php
class Barangharian {
    private $namaBarang = "Mie Instan";
    private $harga;
    private $jumlah;

    // Setter
    public function setNamaBarang($nama) {
        $this->namaBarang = $nama;
    }

    public function setHarga($harga) {
        $this->harga = $harga;
    }

    public function setJumlah($jumlah) {
        $this->jumlah = $jumlah;
    }

    // Getter
    public function getNamaBarang() {
        return $this->namaBarang;
    }

    public function getHarga() {
        return $this->harga;
    }

    public function getJumlah() {
        return $this->jumlah;
    }

    // Hitung total
    public function hitungTotalPembayaran() {
        $total = $this->harga * $this->jumlah;
        return $total;
    }
    
    // Status
    public function statusPembayaran($total) {
        if ($total > 50000) {
            return "Mahal";
        } else {
            return "Murah";
        }
    }
}

// Objek 1
$barang1 = new Barangharian();
$barang1->setNamaBarang("Mie Instan");
$barang1->setHarga(15000);
$barang1->setJumlah(3);

// Objek 2
$barang2 = new Barangharian();
$barang2->setNamaBarang("Kopi");
$barang2->setHarga(3000);
$barang2->setJumlah(5);

// Objek 3
$barang3 = new Barangharian();
$barang3->setNamaBarang("Air Mineral");
$barang3->setHarga(5000);
$barang3->setJumlah(5);

// Tampilkan Barang 1
echo $barang1->getNamaBarang() . "<br>";
echo $barang1->getHarga() . "<br>";
echo $barang1->getJumlah() . "<br>";
echo $barang1->hitungTotalPembayaran() . "<br>";

// Tampilkan Barang 2
echo $barang2->getNamaBarang() . "<br>";
echo $barang2->getHarga() . "<br>";
echo $barang2->getJumlah() . "<br>";
echo $barang2->hitungTotalPembayaran() . "<br>";

// Tampilkan Barang 3
echo $barang3->getNamaBarang() . "<br>";
echo $barang3->getHarga() . "<br>";
echo $barang3->getJumlah() . "<br>";
echo $barang3->hitungTotalPembayaran() . "<br>";

// Total Belanja
$totalBelanja = $barang1->hitungTotalPembayaran() 
              + $barang2->hitungTotalPembayaran() 
              + $barang3->hitungTotalPembayaran();

echo "<br> Total Belanja = Rp " . $totalBelanja;
echo "<br> Status Pembayaran: " . $barang1->statusPembayaran($totalBelanja);
?>