<?php

include_once("KontrakViewTim.php");
include_once("models/Tim.php");

class ViewTim implements KontrakViewTim {

    public function __construct() {
        // Konstruktor kosong
    }

    // Method untuk menampilkan daftar tim
    public function tampilTim($listTim): string {
        $tbody = '';
        $no = 1;
        foreach($listTim as $tim){
            $tbody .= '<tr>';
            $tbody .= '<td class="col-id">'. $no .'</td>';
            $tbody .= '<td>'. htmlspecialchars($tim->getNamaTim()) .'</td>';
            $tbody .= '<td>'. htmlspecialchars($tim->getNegara()) .'</td>';
            $tbody .= '<td>'. htmlspecialchars($tim->getTahunBerdiri()) .'</td>';
            $tbody .= '<td class="col-actions">
                    <a href="index.php?entity=tim&screen=edit&id='. $tim->getId() .'" class="btn btn-edit">Edit</a>
                    <button data-id="'. $tim->getId() .'" class="btn btn-delete">Hapus</button>
                  </td>';
            $tbody .= '</tr>';
            $no++;
        }

        // Load template skin.html yang sama
        $templatePath = __DIR__ . '/../template/skinTim.html';
        $template = '';
        if (file_exists($templatePath)) {
            $template = file_get_contents($templatePath);
            $template = str_replace('<!-- PHP will inject rows here -->', $tbody, $template);
            $total = count($listTim);
            $template = str_replace('Total:', 'Total: ' . $total, $template);
            return $template;
        }

        return $tbody;
    }

    // Method untuk menampilkan form tambah/ubah tim
    public function tampilFormTim($data = null): string {
        $template = file_get_contents(__DIR__ . '/../template/formTim.html');
        if ($data) {
            // Action & ID
            $template = preg_replace('/value="add" id="tim-action"/', 'value="edit" id="tim-action"', $template);
            $template = preg_replace('/value="" id="tim-id"/', 'value="'.htmlspecialchars($data['id']).'" id="tim-id"', $template);

            // Nama
            $template = preg_replace(
                '/(<input[^>]*id="namaTim"[^>]*)(>)/i',
                '$1 value="'.htmlspecialchars($data['nama'] ?? '').'"$2',
                $template
            );

            // Negara
            $template = preg_replace(
                '/(<input[^>]*id="negara"[^>]*)(>)/i',
                '$1 value="'.htmlspecialchars($data['negara'] ?? '').'"$2',
                $template
            );

            // Tahun Berdiri
            $template = preg_replace(
                '/(<input[^>]*id="tahunBerdiri"[^>]*)(>)/i',
                '$1 value="'.htmlspecialchars($data['tahunBerdiri'] ?? '').'"$2',
                $template
            );
        }
        return $template;
    }
}

?>
