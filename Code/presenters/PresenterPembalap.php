<?php

include_once(__DIR__ . "/KontrakPresenter.php");
include_once(__DIR__ . "/../models/TabelPembalap.php");
include_once(__DIR__ . "/../models/Pembalap.php");
include_once(__DIR__ . "/../views/ViewPembalap.php");

class PresenterPembalap implements KontrakPresenter
{
    // Model PembalapQuery untuk operasi database
    private $tabelPembalap; // Instance dari TabelPembalap (Model)
    private $viewPembalap; // Instance dari ViewPembalap (View)

    // Data list pembalap
    private $listPembalap = []; // Menyimpan array objek Pembalap

    public function __construct($tabelPembalap, $viewPembalap)
    {
        $this->tabelPembalap = $tabelPembalap;
        $this->viewPembalap = $viewPembalap;
        $this->initListPembalap();
        // isi mas
    }

    // Method untuk initialisasi list pembalap dari database
    public function initListPembalap()
    {
        $data = $this->tabelPembalap->getAllPembalap();

        $this->listPembalap = [];
        foreach ($data as $item){
            $pembalap = new Pembalap(
                $item['id'],
                $item['nama'],
                $item['tim'],
                $item['negara'],
                $item['poinMusim'],
                $item['jumlahMenang']
            );
            $this->listPembalap[] = $pembalap;
        }
        // isi mas
    }

    // Method untuk menampilkan daftar pembalap menggunakan View
    public function tampilkanPembalap(): string
    {
        $this-> initListPembalap();
        return $this->viewPembalap->tampilPembalap($this->listPembalap);
        // isi mas
    }

    // Method untuk menampilkan form
    public function tampilkanFormPembalap($id = null): string
    {
        $data = null;
        if($id !== null){
            $data = $this->tabelPembalap->getPembalapById($id);
        }
        return $this->viewPembalap->tampilFormPembalap($data);
        // isi juga mas
    }

    // implementasikan metode

    public function tambahPembalap($nama, $tim, $negara, $poinMusim, $jumlahMenang): void {
        // 1. Meminta Model untuk menyimpan data baru ke database
        $this->tabelPembalap->addPembalap($nama, $tim, $negara, $poinMusim, $jumlahMenang);
        
        // 2. Memperbarui list data di Presenter (opsional, tergantung alur aplikasi)
        $this->initListPembalap();
        
        // 3. Mengarahkan kembali (redirect) ke halaman utama (View yang menampilkan list)
        // Note: Pengarahan (redirect) biasanya dilakukan di Controller atau di Presenter 
        // setelah operasi berhasil.
        header("Location: index.php?entity=pembalap");
        // isi ga ya
        exit;
    }
    
    public function ubahPembalap($id, $nama, $tim, $negara, $poinMusim, $jumlahMenang): void {
        // 1. Meminta Model untuk memperbarui data di database
        $this->tabelPembalap->updatePembalap($id, $nama, $tim, $negara, $poinMusim, $jumlahMenang);
        
        // 2. Memperbarui list data
        $this->initListPembalap();
        
        // 3. Mengarahkan kembali ke halaman utama
        header("Location: index.php?entity=pembalap");
        // isi ga ya
        exit;
    }
    
    public function hapusPembalap($id): void {
        $this->tabelPembalap->deletePembalap($id);
        $this->initListPembalap();
        header("Location: index.php?entity=pembalap");
        exit;
    }
}

?>