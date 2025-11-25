<?php

require_once __DIR__ . '/../models/DB.php';
interface KontrakPresenterTim
{
    public function tampilkanTim(): string;
    public function tampilkanFormTim($id=null): string;
    public function tambahTim($namaTim,$negara,$tahunBerdiri): void;
    public function ubahTim($id,$namaTim,$negara,$tahunBerdiri): void;
    public function hapusTim($id): void;
}
?>
