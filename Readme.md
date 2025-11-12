# Proyek Form Pemesanan Memphis Fried Chicken (MFC)

Ini adalah proyek latihan PHP sederhana untuk mensimulasikan form pemesanan ayam goreng. Proyek ini mencakup penanganan form HTML, logika perhitungan harga dengan PHP, dan penyimpanan data pesanan ke dalam file JSON.

## Fitur

* **Form Pemesanan**: Pengguna dapat memilih cabang, jumlah item (dada, paha, nasi), dan teknik penggorengan.
* **Perhitungan Harga Dinamis**: Harga satuan akan disesuaikan berdasarkan:
    * **Cabang**: Cabang Cikarang memiliki harga Rp 1.000 lebih mahal per item.
    * **Teknik "Speed Fry"**: Menambah biaya Rp 3.000 untuk item ayam (tidak termasuk nasi).
* **Penyimpanan Data**: Setiap pesanan yang disubmit akan disimpan ke dalam file `data/data.json`.
* **Tampilan Data**: Halaman `datapesanan.php` akan membaca file JSON dan menampilkan riwayat semua pesanan dalam bentuk tabel.

## Struktur File

Proyek ini menggunakan struktur file berikut:

/ (Folder Proyek Utama Anda)
│
├── 📄 index.php           
├── 📄 datapesanan.php     
├── 📄 README.md           
│
├── 📁 data/
│   └── 📄 data.json       
│
├── 📁 image/
│   └── 📄 logo_mfc.JPG    
│
└── 📁 style/
    └── 📄 bootstrap.css   
## Cara Menjalankan

1.  Pastikan Anda memiliki server web lokal (seperti XAMPP).
2.  Tempatkan seluruh folder proyek ini ke dalam `htdocs` Anda.
3.  Buka browser Anda dan arahkan ke `http://localhost/SoalAyamGoreng/`.
4.  Lakukan pemesanan melalui `index.php`.
5.  Klik tombol "Lihat Data Pesanan" untuk melihat riwayat di `datapesanan.php`.