<?php

// Class Pembalap merepresentasikan data seorang pembalap F1/MotoGP/dll
class Pembalap{

    // Properti private agar hanya bisa diakses melalui getter & setter
    private $id;
    private $nama;
    private $tim;
    private $negara;
    private $poinMusim;
    private $jumlahMenang;

    // Constructor untuk menginisialisasi seluruh properti saat objek dibuat
    public function __construct($id, $nama, $tim, $negara, $poinMusim, $jumlahMenang){
        $this->id = $id;
        $this->nama = $nama;
        $this->tim = $tim;
        $this->negara = $negara;
        $this->poinMusim = $poinMusim;
        $this->jumlahMenang = $jumlahMenang;
    }

    // Getter untuk mengambil nilai id
    public function getId(){
        return $this->id;
    }
    // Getter untuk mengambil nama pembalap
    public function getNama(){
        return $this->nama;
    }
    // Getter untuk mengambil tim pembalap
    public function getTim(){
        return $this->tim;
    }
    // Getter untuk mengambil negara asal
    public function getNegara(){
        return $this->negara;
    }
    // Getter untuk poin musim balapan
    public function getPoinMusim(){
        return $this->poinMusim;
    }
    // Getter untuk jumlah kemenangan
    public function getJumlahMenang(){
        return $this->jumlahMenang;
    }

    // Setter untuk mengubah nama pembalap
    public function setNama($nama){
        $this->nama = $nama;
    }
    // Setter untuk mengubah tim
    public function setTim($tim){
        $this->tim = $tim;
    }
    // Setter untuk mengubah negara asal
    public function setNegara($negara){
        $this->negara = $negara;
    }
    // Setter untuk mengubah poin musim
    public function setPoinMusim($poinMusim){
        $this->poinMusim = $poinMusim;
    }
    // Setter untuk mengubah jumlah kemenangan
    public function setJumlahMenang($jumlahMenang){
        $this->jumlahMenang = $jumlahMenang;
    }
}
?>
