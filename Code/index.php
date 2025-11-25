<?php

include_once("models/DB.php");

// Pembalap
include("models/TabelPembalap.php");
include("views/ViewPembalap.php");
include("presenters/PresenterPembalap.php");

// Tim
include("models/TabelTim.php");
include("views/ViewTim.php");
include("presenters/PresenterTim.php");

// Inisialisasi Presenter
$tabelPembalap = new TabelPembalap('localhost', 'mvp_db', 'root', '');
$viewPembalap = new ViewPembalap();
$presenterPembalap = new PresenterPembalap($tabelPembalap, $viewPembalap);

$tabelTim = new TabelTim('localhost', 'mvp_db', 'root', '');
$viewTim = new ViewTim();
$presenterTim = new PresenterTim($tabelTim, $viewTim);

// Tentukan entity default jika tidak ada di GET/POST
$entity = $_POST['entity'] ?? $_GET['entity'] ?? 'pembalap';

// Handle layar/form add/edit
if (isset($_GET['screen'])) {
    $screen = $_GET['screen'];
    $id = $_GET['id'] ?? null;

    // ---------------------------
    // Handle DELETE via GET
    // ---------------------------
    if ($screen === 'delete') {
        if ($entity === 'pembalap') {
            $presenterPembalap->hapusPembalap($id);
        } else if ($entity === 'tim') {
            $presenterTim->hapusTim($id);
        } else {
            die("Entity tidak valid");
        }
        exit();
    }

    // ---------------------------
    // Handle FORM Add/Edit
    // ---------------------------
    if ($screen === 'add' || $screen === 'edit') {
        if ($entity === 'pembalap') {
            echo $presenterPembalap->tampilkanFormPembalap($id);
        } else if ($entity === 'tim') {
            echo $presenterTim->tampilkanFormTim($id);
        } else {
            die("Entity tidak valid");
        }
        exit();
    }
}


// Handle aksi POST
if(isset($_POST['action'])){
    $action = $_POST['action'];

    if($entity === 'pembalap'){
        if($action === 'add'){
            $presenterPembalap->tambahPembalap(
                $_POST['nama'],
                $_POST['tim'],
                $_POST['negara'],
                $_POST['poinMusim'],
                $_POST['jumlahMenang']
            );
        } else if($action === 'edit'){
            $presenterPembalap->ubahPembalap(
                $_POST['id'],
                $_POST['nama'],
                $_POST['tim'],
                $_POST['negara'],
                $_POST['poinMusim'],
                $_POST['jumlahMenang']
            );
        } else if($action === 'delete' && isset($_POST['id'])){
            $presenterPembalap->hapusPembalap($_POST['id']);
        }
    } else if($entity === 'tim'){
        if($action === 'add'){
            $presenterTim->tambahTim(
                $_POST['namaTim'],
                $_POST['negara'],
                $_POST['tahunBerdiri']
            );
        } else if($action === 'edit'){
            $presenterTim->ubahTim(
                $_POST['id'],
                $_POST['namaTim'],
                $_POST['negara'],
                $_POST['tahunBerdiri']
            );
        } else if($action === 'delete' && isset($_POST['id'])){
            $presenterTim->hapusTim($_POST['id']);
        }
    }

    // header("Location: index.php");
    // exit();
}

// Tampilkan daftar pembalap dan tim
$htmlPembalap = $presenterPembalap->tampilkanPembalap();
$htmlTim = $presenterTim->tampilkanTim();

echo $htmlPembalap;
echo "<br><br>";
echo $htmlTim;

?>
