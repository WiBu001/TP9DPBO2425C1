<?php

include_once(__DIR__ . "/KontrakPresenterTim.php");
include_once(__DIR__ . "/../models/TabelTim.php");
include_once(__DIR__ . "/../models/Tim.php"); // class Tim
include_once(__DIR__ . "/../views/ViewTim.php");

class PresenterTim implements KontrakPresenterTim
{
    private $tabelTim; // instance dari TabelTim (Model)
    private $viewTim;  // instance dari ViewTim (View)
    private $listTim = []; // array Tim

    public function __construct($tabelTim, $viewTim)
    {
        $this->tabelTim = $tabelTim;
        $this->viewTim = $viewTim;
        $this->initListTim();
    }

    // Inisialisasi list tim dari database
    public function initListTim()
    {
        $data = $this->tabelTim->getAllTim();
        $this->listTim = [];
        foreach($data as $item){
            $tim = new Tim(
                $item['id'],
                $item['nama'],
                $item['negara'],
                $item['tahunBerdiri']
            );
            $this->listTim[] = $tim;
        }
    }

    // Tampilkan daftar tim
    public function tampilkanTim(): string
    {
        $this->initListTim();
        return $this->viewTim->tampilTim($this->listTim);
    }

    // Tampilkan form add/edit tim
    public function tampilkanFormTim($id = null): string
    {
        $data = null;
        if($id !== null){
            $data = $this->tabelTim->getTimById($id);
        }
        return $this->viewTim->tampilFormTim($data);
    }

    // Tambah tim
    public function tambahTim($namaTim, $negara, $tahunBerdiri): void
    {
        $this->tabelTim->addTim($namaTim, $negara, $tahunBerdiri);
        $this->initListTim();
        header("Location: index.php?entity=tim");
        exit;
    }

    // Ubah tim
    public function ubahTim($id, $namaTim, $negara, $tahunBerdiri): void
    {
        $this->tabelTim->updateTim($id, $namaTim, $negara, $tahunBerdiri);
        $this->initListTim();
        header("Location: index.php?entity=tim");
        exit;
    }

    // Hapus tim
    public function hapusTim($id): void
    {
        $this->tabelTim->deleteTim($id);
        $this->initListTim();
        header("Location: index.php?entity=tim");
        exit;
    }
}
?>
