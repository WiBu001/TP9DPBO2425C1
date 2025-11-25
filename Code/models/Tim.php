<?php

// Class Tim merepresentasikan data sebuah tim dalam sistem
class Tim
{
    // Properti private agar hanya bisa diakses lewat getter dan setter
    private $id;
    private $namaTim;
    private $negara;
    private $tahunBerdiri;

    // Constructor untuk menginisialisasi objek Tim saat dibuat
    public function __construct($id, $namaTim, $negara, $tahunBerdiri)
    {
        $this->id = $id;                      // ID unik tim
        $this->namaTim = $namaTim;            // Nama tim
        $this->negara = $negara;              // Negara asal tim
        $this->tahunBerdiri = $tahunBerdiri;  // Tahun berdiri tim
    }

    // ======================
    //        GETTER
    // ======================

    // Mengambil ID tim
    public function getId()
    {
        return $this->id;
    }

    // Mengambil nama tim
    public function getNamaTim()
    {
        return $this->namaTim;
    }

    // Mengambil negara asal tim
    public function getNegara()
    {
        return $this->negara;
    }

    // Mengambil tahun berdirinya tim
    public function getTahunBerdiri()
    {
        return $this->tahunBerdiri;
    }

    // ======================
    //        SETTER
    // ======================

    // Mengubah nama tim
    public function setNamaTim($namaTim)
    {
        $this->namaTim = $namaTim;
    }

    // Mengubah negara asal tim
    public function setNegara($negara)
    {
        $this->negara = $negara;
    }

    // Mengubah tahun berdirinya tim
    public function setTahunBerdiri($tahunBerdiri)
    {
        $this->tahunBerdiri = $tahunBerdiri;
    }
}
?>
