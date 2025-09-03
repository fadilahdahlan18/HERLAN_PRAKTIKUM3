<?php
class Pembeli {
    private $id;
    private $kartu;
    private $totalBelanja;
    private $diskon = 0;

    // Setter
    public function setId($id) {
        $this->id = $id;
    }
    public function setKartu($kartu) {
        $this->kartu = $kartu;
    }
    public function setTotalBelanja($totalBelanja) {
        $this->totalBelanja = $totalBelanja;
    }

    // Getter
    public function getId() {
        return $this->id;
    }
    public function getKartu() {
        return $this->kartu;
    }
    public function getTotalBelanja() {
        return $this->totalBelanja;
    }
    public function getDiskon() {
        return $this->diskon;
    }

    // Method hitung
    public function hitung() {
        switch ($this->kartu) {
            case "ya":
                if ($this->totalBelanja > 500000) {
                    $this->diskon = 50000;
                } elseif ($this->totalBelanja > 100000) {
                    $this->diskon = 15000;
                }
                break;

            case "tidak":
                if ($this->totalBelanja > 100000) {
                    $this->diskon = 5000;
                }
                break;
        }

        $totalBayar = $this->totalBelanja - $this->diskon;

        echo "Pembeli ke-{$this->getId()}<br>";
        echo "Kartu Member: {$this->getKartu()}<br>";
        echo "Total Belanja: Rp {$this->getTotalBelanja()}<br>";
        echo "Diskon: Rp {$this->getDiskon()}<br>";
        echo "Total Bayar: Rp {$totalBayar}<br><br>";
    }
}

// Contoh pemanggilan dengan setter
$p1 = new Pembeli();
$p1->setId(1);
$p1->setKartu("ya");
$p1->setTotalBelanja(200000);

$p2 = new Pembeli();
$p2->setId(2);
$p2->setKartu("ya");
$p2->setTotalBelanja(570000);

$p3 = new Pembeli();
$p3->setId(3);
$p3->setKartu("tidak");
$p3->setTotalBelanja(120000);

$p4 = new Pembeli();
$p4->setId(4);
$p4->setKartu("tidak");
$p4->setTotalBelanja(90000);

// Hitung & tampilkan
$p1->hitung();
$p2->hitung();
$p3->hitung();
$p4->hitung();
?>