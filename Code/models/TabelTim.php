<?php
// Memuat kelas DB untuk koneksi database dan interface KontrakModelTim
include_once("models/DB.php");
include_once("KontrakModelTim.php");

// Kelas TabelTim bertanggung jawab untuk operasi CRUD pada tabel 'tim'
class TabelTim extends DB implements KontrakModelTim
{
    // Constructor memanggil constructor parent (DB) untuk membuat koneksi
    public function __construct($host, $db_name, $username, $password)
    {
        parent::__construct($host, $db_name, $username, $password);
    }

    // Mengambil semua data tim dari tabel
    public function getAllTim(): array
    {
        $query = "SELECT * FROM tim";
        $this->executeQuery($query);           // Eksekusi query
        return $this->getAllResult();          // Mengambil seluruh hasil
    }

    // Mengambil satu data tim berdasarkan ID
    public function getTimById($id): ?array
    {
        $this->executeQuery(
            "SELECT * FROM tim WHERE id = :id",
            ['id'=>$id]                        // Parameter binding untuk keamanan
        );
        $result = $this->getAllResult();       // Ambil hasil
        return $result[0] ?? null;             // Jika tidak ada, return null
    }

    // Menambahkan data tim baru
    public function addTim($namaTim, $negara, $tahunBerdiri): void
    {
        $query = "INSERT INTO tim (nama, negara, tahunBerdiri)
                  VALUES (:nama, :negara, :tahunBerdiri)";
        
        // Parameter yang akan di-binding ke query
        $params = [
            'nama'=>$namaTim,
            'negara'=>$negara,
            'tahunBerdiri'=>$tahunBerdiri,
        ];

        $this->executeQuery($query, $params);  // Eksekusi INSERT
    }

    // Mengubah data tim berdasarkan ID
    public function updateTim($id, $namaTim, $negara, $tahunBerdiri): void
    {
        $query = "UPDATE tim
                  SET nama=:nama, negara=:negara, tahunBerdiri=:tahunBerdiri
                  WHERE id=:id";

        // Parameter binding
        $params = [
            'id'=>$id,
            'nama'=>$namaTim,
            'negara'=>$negara,
            'tahunBerdiri'=>$tahunBerdiri,
        ];

        $this->executeQuery($query, $params);  // Eksekusi UPDATE
    }

    // Menghapus data tim berdasarkan ID
    public function deleteTim($id): void
    {
        $query = "DELETE FROM tim WHERE id=:id";
        $this->executeQuery($query, ['id'=>$id]); // Eksekusi DELETE
    }
}
?>
