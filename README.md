# TP9DPBO2425C1

## Janji

Saya Daffa Dhiyaa Candra dengan NIM 2404286 mengerjakan  
TP 9 dalam mata kuliah Desain dan Pemrograman  
Berorientasi Objek untuk keberkahanNya maka saya tidak  
melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.  

## Deskripsi Program
Program ini adalah sistem sederhana untuk **manajemen pembalap dan tim** menggunakan **PHP, MySQL, dan arsitektur MVP (Model-View-Presenter)**.  
Fitur utama:
- CRUD Pembalap (Create, Read, Update, Delete)
- CRUD Tim
- Form tambah dan edit
- Konfirmasi hapus melalui JavaScript
- Tampilan responsif dengan CSS minimalis

---

## Desain Program

### 1. Struktur Folder

/project-root  
│  
├─ /models # Model untuk mengakses database  
│ ├─ DB.php  
│ ├─ KontrakModel.php  
│ ├─ KontrakModelTim.php  
│ ├─ Tim.php  
│ ├─ Pembalap.php  
│ ├─ TabelPembalap.php  
│ └─ TabelTim.php  
│  
├─ /views # View untuk menampilkan data dan form  
│ ├─ ViewPembalap.php  
│ ├─ ViewTim.php  
│ ├─ KontrakPresenter.php  
│ └─ KontrakPresenterTim.php    
│  
├─ /presenters # Presenter untuk menghubungkan Model & View  
│ ├─ KontrakPresenter.php  
│ ├─ KontrakPresenterTim.php  
│ ├─ PresenterPembalap.php  
│ └─ PresenterTim.php  
│  
├─ /template  
│ ├─ form.html  
│ ├─ formTim.html  
│ ├─ skin.html  
│ └─ skinTim.html  
│  
└─ index.php # Entry point utama  

### 2. Alur Program
1. **Request masuk ke `index.php`**
2. Tentukan **entity** (`pembalap` atau `tim`) dari `$_POST` / `$_GET` atau default `'pembalap'`.
3. **Handle screen**:
   - Jika `screen=add` atau `screen=edit`, tampilkan form sesuai entity.
4. **Handle aksi POST**:
   - Tambah, ubah, hapus untuk pembalap atau tim.
   - Tombol hapus menggunakan **JS + form dinamis** untuk mengirim `id`, `action`, `entity`.
5. Tampilkan daftar pembalap dan tim di halaman utama.

## Dokumentasi  



https://github.com/user-attachments/assets/848ebf45-d0a3-4812-a978-20acfed3ec6a

