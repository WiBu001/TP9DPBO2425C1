<?php

interface KontrakModelTim
{
    public function getAllTim(): array;
    public function getTimById($id): ?array;

    public function addTim($namaTim, $negara, $tahunBerdiri): void;
    public function updateTim($id, $namaTim, $negara, $tahunBerdiri): void;
    public function deleteTim($id): void;
}
