**Laporan Praktikum Pemrograman Web – Pertemuan 7 (Laravel)**  
**1. Halaman Identitas**  
  
|  |  |  
| - | - |  
| **Komponen** |  **Keterangan** |  
| **Judul Praktikum** |  Praktikum Pemrograman Web – Pertemuan 7 (Laravel): CRUD Update, Delete, Pencarian, dan Filter dengan Laravel |  
| **Mata Kuliah** |  INF11197 – Praktikum Pemrograman Web (Semester V) |  
| **Nama** |  Al Adlhu Sodri Niwrad |  
| **NIM** |  2401020015 |  
| **Repository** |  [https://github.com/aladlhuu-hdp/praktikum-web-2401020015/tree/praktikum-7](https://github.com/aladlhuu-hdp/praktikum-web-2401020015/tree/praktikum-7 "https://github.com/aladlhuu-hdp/praktikum-web-2401020015/tree/praktikum-7") |  
| **Branch** |  `praktikum-7` |  
  
**2. Tujuan Praktikum**  
Setelah menyelesaikan praktikum Pertemuan 7, mahasiswa mampu:  
1. Mengintegrasikan operasi **Update** dan **Delete** ke dalam aplikasi Laravel berbasis **PDO** (`DB::connection()->getPdo()`).  
2. Menambahkan fitur **pencarian** (`NIM`, `nama`, dan `email`) serta **filter** (`program_studi_id`) menggunakan *prepared statement* dengan placeholder unik.  
3. Menerapkan validasi input, pemeriksaan duplikasi data (`NIM` dan `email`), token **CSRF** (`@csrf`), *method spoofing* (`@method('PUT')` dan `@method('DELETE')`), serta *error handling* (`try-catch` dan `report()`).  
4. Melakukan pengujian integrasi seluruh operasi CRUD (Create, Read, Update, Delete) beserta penanganan error dan mendokumentasikan hasilnya melalui Git secara terstruktur.  
**3. Dasar Teori**  
**3.1 Operasi Update dan Delete pada Laravel dengan PDO**  
- Update: Data lama diambil berdasarkan `id` untuk ditampilkan pada form edit (`GET /mahasiswa/{id}/edit`). Saat form dikirim (`PUT /mahasiswa/{id}`), Laravel memvalidasi input, memeriksa duplikasi `nim` atau `email` pada baris lain (`AND id <> :id`), lalu mengeksekusi perintah `UPDATE` melalui prepared statement PDO.  
- Delete: Penghapusan dilakukan melalui form `POST` yang dilengkapi `@csrf` dan `@method('DELETE')` menuju `DELETE /mahasiswa/{id}`. Nilai `rowCount()` dari `PDOStatement` digunakan untuk memastikan apakah baris benar-benar terhapus atau `id` tidak ditemukan.  
**3.2 Pencarian dan Filter Dinamis dengan Prepared Statement**  
Pencarian menggunakan operator SQL `LIKE` pada kolom `nim`, `nama`, dan `email` dengan masing-masing placeholder berbeda (`:kata_kunci_nim`, `:kata_kunci_nama`, `:kata_kunci_email`) agar kompatibel dengan native prepared statement PDO. Kondisi dasar `WHERE 1 = 1` mempermudah penyusunan klausa `AND` secara bertahap untuk pencarian kata kunci maupun filter `program_studi_id`.  
**3.3 Keamanan Form dan Penanganan Error**  
- **CSRF & Method Spoofing:** HTML form hanya mendukung `GET` dan `POST`, sehingga Laravel menyediakan `@csrf` untuk validasi token keamanan dan `@method('PUT')` / `@method('DELETE')` untuk memetakan request ke route `PUT` dan `DELETE`.  
- **Error Handling:** Blok `try-catch (\Throwable $error)` menangkap kegagalan koneksi atau query, mencatat detail teknis menggunakan `report($error)`, dan menampilkan pesan yang aman kepada pengguna tanpa membocorkan struktur basis data.  
  
---  
**4. Langkah Kerja**  
1. **Verifikasi Lingkungan dan Basis Data:** Memastikan layanan MySQL aktif dan basis data `praktikum_web_2401020015` memiliki tabel `program_studi` serta `mahasiswa` (`id` sebagai *primary key* `AUTO_INCREMENT`) dengan 4 data awal (`Rina Kurnia`, `Aisyah Nazwa`, `Nabiilah Rifa`, dan `Munfarida`).  
2. **Penyiapan Branch `praktikum-7`:** Membuat dan menyinkronkan branch `praktikum-7` agar perubahan terisolasi tanpa mengganggu branch lain maupun pekerjaan modul berikutnya.  
3. **Implementasi & Penyelarasan Route CRUD (`routes/web.php`):**  
  - `GET /mahasiswa` (`mahasiswa.index`): Read data dengan pencarian (`q`) dan filter (`program_studi_id`).  
  - `POST /mahasiswa` (`mahasiswa.store`): Create data dengan validasi dan pengecekan duplikat.  
  - `GET /mahasiswa/{id}/edit` (`mahasiswa.edit`): Memuat data lama ke form edit serta mengarahkan kembali dengan pesan `gagal` jika terjadi kegagalan.  
  - `PUT /mahasiswa/{id}` (`mahasiswa.update`): Validasi, cek duplikat (`id <> :id`), dan eksekusi `UPDATE` PDO.  
  - `DELETE /mahasiswa/{id}` (`mahasiswa.destroy`): Eksekusi `DELETE` PDO dan pengecekan `rowCount()`.  
4. **Implementasi View Blade Tanpa CSS:** Memastikan `resources/views/mahasiswa.blade.php` (form Create, Pencarian & Filter, Tabel + tombol Ubah/Hapus) dan `resources/views/mahasiswa-edit.blade.php` (form Edit dengan `old()` dan `@method('PUT')`) berjalan sesuai rancangan.  
5. **Pembuatan Pengujian Otomatis (`tests/Feature/MahasiswaCrudModul7Test.php`):** Menyusun 7 skenario pengujian Feature berbasis Pest/PHPUnit untuk memvalidasi seluruh operasi CRUD, pencarian, filter, duplikasi, dan error handling `500`.  
6. **Pengujian Langsung di Browser & Pengambilan Screenshot:** Menjalankan `php artisan serve` di `http://127.0.0.1:8000/mahasiswa`, menguji seluruh alur antarmuka melalui Firefox Marionette, dan menyimpan tangkapan layar ke `docs/screenshots/`.  
7. **Dokumentasi & Integrasi GitHub:** Menyusun laporan ini dan melakukan commit serta push ke remote branch `praktikum-7`.  
  
---  
**5. Hasil Implementasi**  
**5.1 Daftar Route Mahasiswa**  
Hasil verifikasi menggunakan `php artisan route:list --path=mahasiswa`:  
  
|  |  |  |  |  
| - | - | - | - |  
| **Method** |  **URI** |  **Nama Route** |  **Fungsi** |  
| `GET\|HEAD` |  `mahasiswa` |  `mahasiswa.index` |  Menampilkan daftar mahasiswa, pencarian (`q`), dan filter (`program_studi_id`). |  
| `POST` |  `mahasiswa` |  `mahasiswa.store` |  Memvalidasi input, cek duplikat, dan menyimpan mahasiswa baru. |  
| `GET\|HEAD` |  `mahasiswa/{id}/edit` |  `mahasiswa.edit` |  Membuka form ubah data mahasiswa berdasarkan `id`. |  
| `PUT` |  `mahasiswa/{id}` |  `mahasiswa.update` |  Memvalidasi input, cek duplikat (`id <> :id`), dan memperbarui data. |  
| `DELETE` |  `mahasiswa/{id}` |  `mahasiswa.destroy` |  Menghapus data mahasiswa berdasarkan `id` dengan `rowCount()`. |  
  
   
**5.2 Ringkasan File yang Digunakan & Ditambahkan**  
- `routes/web.php`: Menyediakan 5 route CRUD PDO mahasiswa beserta penyelarasan blok `catch` pada `mahasiswa.edit` agar melakukan redirect dengan flash message `'Data gagal dibuka untuk diubah.'`.  
- `resources/views/mahasiswa.blade.php`: Halaman indeks tanpa CSS berisi notifikasi flash (`berhasil`/`gagal`), error validasi, form Tambah Mahasiswa, form Pencarian dan Filter, serta tabel Daftar Mahasiswa dengan tombol `Ubah` dan `Hapus`.  
- `resources/views/mahasiswa-edit.blade.php`: Halaman ubah data tanpa CSS dengan `@csrf`, `@method('PUT')`, dan pengisian nilai `old(..., $mahasiswa[...])`.  
- `tests/Feature/MahasiswaCrudModul7Test.php`: Suite pengujian otomatis untuk 7 skenario Modul 7.  
  
---  
**6. Dokumentasi Pengujian**  
**6.1 Pengujian Otomatis (Pest / PHPUnit)**  
Perintah yang dijalankan:  
```  
php artisan test tests/Feature/MahasiswaCrudModul7Test.php  
   
```  
Hasil eksekusi: **7 passed (40 assertions)** dalam `821 ms`, mencakup skenario Read, Pencarian & Filter, Create + tolak duplikat, Edit & Update + tolak duplikat, Edit ID tidak ditemukan, Delete + ID tidak ditemukan, serta Error Handling DB `500`.  
**6.2 Tabel Skenario Pengujian Manual (Browser)**  
  
|  |  |  |  |  |  
| - | - | - | - | - |  
| **No** |  **Skenario Uji** |  **Input / Aksi** |  **Hasil yang Diharapkan** |  **Status** |  
| 1 |  Read awal tanpa filter |  Buka `/mahasiswa` |  Seluruh data mahasiswa tampil terurut `nim` beserta aksi `Ubah` dan `Hapus`. |  Lulus |  
| 2 |  Pencarian & filter |  `q=Rina`, `program_studi_id=1` (`Teknik Informatika`) |  URL memuat parameter filter, tabel hanya menampilkan `Rina Kurnia`, dan nilai filter tetap terpilih. |  Lulus |  
| 3 |  Create data valid |  Tambah `2201020099` (`Budi Pratama`, `budi.pratama@example.com`, usia `21`, `Sistem Informasi`) |  Redirect ke `/mahasiswa`, pesan `"Data mahasiswa berhasil ditambahkan."` tampil, dan baris baru muncul di tabel. |  Lulus |  
| 4 |  Buka form Edit |  Klik `Ubah` pada baris `Budi Pratama` |  Halaman `/mahasiswa/{id}/edit` menampilkan data lama pada setiap field form. |  Lulus |  
| 5 |  Update data valid |  Ubah menjadi `Budi Pratama Putra`, `budi.putra@example.com`, usia `22` |  Redirect ke `/mahasiswa`, pesan `"Data mahasiswa berhasil diperbarui."` tampil, dan tabel menampilkan data terbaru. |  Lulus |  
| 6 |  Update email duplikat |  Ubah email menjadi `rina@example.com` (milik mahasiswa lain) |  Update ditolak, kembali ke form edit dengan pesan `"NIM atau email sudah digunakan mahasiswa lain."` serta input tetap bertahan. |  Lulus |  
| 7 |  Delete data |  Klik `Hapus` pada baris `Budi Pratama Putra` dan setujui konfirmasi |  Redirect ke `/mahasiswa`, pesan `"Data mahasiswa berhasil dihapus."` tampil, dan data uji terhapus dari tabel. |  Lulus |  
  
   
**6.3 Screenshot Pengujian Aktual**  
***1. Halaman Indeks Awal (****`/mahasiswa`****)***  
![](data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAAABmJLR0QA/wD/AP+gvaeTAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAAxElEQVR4nO1W0Q6AIAiE/v+bpaeaYyYc6NLVvbRm484DL1lEKAIRIWaG1zQ4IgAhsHCMJkc31BXQKmbtvF73iOkKQIvV8LbpFqAJ9Dvac2Z2iQ4N4UiYQ2gJ9G7g6TsupQw7UpHjefTCBCEmwueEaPAMhBzQBVDC+tkit2pOOQWXEx5H0gIy/ScK/Atq0os4k5ihHOilHJyYyyfhTIjIJg48idQ5EME6DrwlZB0HthaQcRG+FbeQuaZ/ewb2ScJfQBSe9p77EZ7a26s/yQAAAABJRU5ErkJggg==)  
***2. Pencarian dan Filter (****`q=Rina`* ***dan*** *`Teknik Informatika`****)***  
![](data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAAABmJLR0QA/wD/AP+gvaeTAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAAxElEQVR4nO1W0Q6AIAiE/v+bpaeaYyYc6NLVvbRm484DL1lEKAIRIWaG1zQ4IgAhsHCMJkc31BXQKmbtvF73iOkKQIvV8LbpFqAJ9Dvac2Z2iQ4N4UiYQ2gJ9G7g6TsupQw7UpHjefTCBCEmwueEaPAMhBzQBVDC+tkit2pOOQWXEx5H0gIy/ScK/Atq0os4k5ihHOilHJyYyyfhTIjIJg48idQ5EME6DrwlZB0HthaQcRG+FbeQuaZ/ewb2ScJfQBSe9p77EZ7a26s/yQAAAABJRU5ErkJggg==)  
***3. Tambah Data Mahasiswa Berhasil (Create)***  
![](data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAAABmJLR0QA/wD/AP+gvaeTAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAAxElEQVR4nO1W0Q6AIAiE/v+bpaeaYyYc6NLVvbRm484DL1lEKAIRIWaG1zQ4IgAhsHCMJkc31BXQKmbtvF73iOkKQIvV8LbpFqAJ9Dvac2Z2iQ4N4UiYQ2gJ9G7g6TsupQw7UpHjefTCBCEmwueEaPAMhBzQBVDC+tkit2pOOQWXEx5H0gIy/ScK/Atq0os4k5ihHOilHJyYyyfhTIjIJg48idQ5EME6DrwlZB0HthaQcRG+FbeQuaZ/ewb2ScJfQBSe9p77EZ7a26s/yQAAAABJRU5ErkJggg==)  
***4. Form Ubah Mahasiswa (****`/mahasiswa/{id}/edit`****)***  
![](data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAAABmJLR0QA/wD/AP+gvaeTAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAAxElEQVR4nO1W0Q6AIAiE/v+bpaeaYyYc6NLVvbRm484DL1lEKAIRIWaG1zQ4IgAhsHCMJkc31BXQKmbtvF73iOkKQIvV8LbpFqAJ9Dvac2Z2iQ4N4UiYQ2gJ9G7g6TsupQw7UpHjefTCBCEmwueEaPAMhBzQBVDC+tkit2pOOQWXEx5H0gIy/ScK/Atq0os4k5ihHOilHJyYyyfhTIjIJg48idQ5EME6DrwlZB0HthaQcRG+FbeQuaZ/ewb2ScJfQBSe9p77EZ7a26s/yQAAAABJRU5ErkJggg==)  
***5. Pembaruan Data Berhasil (Update)***  
![](data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAAABmJLR0QA/wD/AP+gvaeTAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAAxElEQVR4nO1W0Q6AIAiE/v+bpaeaYyYc6NLVvbRm484DL1lEKAIRIWaG1zQ4IgAhsHCMJkc31BXQKmbtvF73iOkKQIvV8LbpFqAJ9Dvac2Z2iQ4N4UiYQ2gJ9G7g6TsupQw7UpHjefTCBCEmwueEaPAMhBzQBVDC+tkit2pOOQWXEx5H0gIy/ScK/Atq0os4k5ihHOilHJyYyyfhTIjIJg48idQ5EME6DrwlZB0HthaQcRG+FbeQuaZ/ewb2ScJfQBSe9p77EZ7a26s/yQAAAABJRU5ErkJggg==)  
***6. Penolakan Update dengan Email Duplikat***  
![](data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAAABmJLR0QA/wD/AP+gvaeTAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAAxElEQVR4nO1W0Q6AIAiE/v+bpaeaYyYc6NLVvbRm484DL1lEKAIRIWaG1zQ4IgAhsHCMJkc31BXQKmbtvF73iOkKQIvV8LbpFqAJ9Dvac2Z2iQ4N4UiYQ2gJ9G7g6TsupQw7UpHjefTCBCEmwueEaPAMhBzQBVDC+tkit2pOOQWXEx5H0gIy/ScK/Atq0os4k5ihHOilHJyYyyfhTIjIJg48idQ5EME6DrwlZB0HthaQcRG+FbeQuaZ/ewb2ScJfQBSe9p77EZ7a26s/yQAAAABJRU5ErkJggg==)  
***7. Penghapusan Data Berhasil (Delete)***  
![](data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAAABmJLR0QA/wD/AP+gvaeTAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAAxElEQVR4nO1W0Q6AIAiE/v+bpaeaYyYc6NLVvbRm484DL1lEKAIRIWaG1zQ4IgAhsHCMJkc31BXQKmbtvF73iOkKQIvV8LbpFqAJ9Dvac2Z2iQ4N4UiYQ2gJ9G7g6TsupQw7UpHjefTCBCEmwueEaPAMhBzQBVDC+tkit2pOOQWXEx5H0gIy/ScK/Atq0os4k5ihHOilHJyYyyfhTIjIJg48idQ5EME6DrwlZB0HthaQcRG+FbeQuaZ/ewb2ScJfQBSe9p77EZ7a26s/yQAAAABJRU5ErkJggg==)  
  
---  
**7. Analisis dan Pembahasan**  
1. **Kompatibilitas Placeholder PDO:** Penggunaan tiga placeholder berbeda (`:kata_kunci_nim`, `:kata_kunci_nama`, `:kata_kunci_email`) pada query pencarian terbukti berjalan stabil dengan *native prepared statement* MySQL tanpa memicu error parameter binding.  
2. **Pencegahan Konflik Identitas saat Update:** Klausa `WHERE (nim = :nim OR email = :email) AND id <> :id` berhasil mencegah mahasiswa memakai `nim` atau `email` milik mahasiswa lain, sekaligus tetap mengizinkan mahasiswa menyimpan perubahan tanpa mengubah `nim`/`email` miliknya sendiri.  
3. **Kendala yang Ditemukan dan Solusinya:**  
  - *Penyelarasan blok `catch` pada `GET /mahasiswa/{id}/edit`:* Sebelumnya blok `catch` mengembalikan response `500` mentah. Blok tersebut disesuaikan agar melakukan redirect ke `mahasiswa.index` dengan flash message `'Data gagal dibuka untuk diubah.'` sesuai ketentuan Percobaan 3 Modul 7.  
  - *Pengujian otomatis sebelumnya:* File `tests/Feature/MahasiswaPdoTest.php` mengacu pada struktur route Pertemuan 5 (`/mahasiswa/{nim}`). Untuk menjaga riwayat modul sebelumnya tanpa menghapus file lama, dibuat file uji terpisah `tests/Feature/MahasiswaCrudModul7Test.php` yang menguji seluruh skenario Modul 7 secara menyeluruh.  
  - *Keberlanjutan Modul 9–12:* Seluruh route dan view Modul 7 terisolasi pada prefix `/mahasiswa` dan tabel `mahasiswa` / `program_studi`, sehingga tidak berbenturan dengan fitur MVC `Buku` maupun autentikasi pada modul berikutnya.  
  
---  
**8. Kesimpulan**  
Seluruh kebutuhan praktikum **Pertemuan 7** telah berhasil diimplementasikan dan diuji secara nyata pada aplikasi Laravel:  
- Operasi **Create, Read, Update, dan Delete** berbasis PDO berjalan dengan validasi input, pengecekan duplikat, token CSRF, *method spoofing*, serta *error handling* yang aman.  
- Fitur **pencarian dan filter** berdasarkan `nim`, `nama`, `email`, dan `program_studi_id` berfungsi akurat dan mempertahankan parameter filter aktif pada antarmuka.  
- Pengujian otomatis (`7 passed, 40 assertions`) dan pengujian manual di browser (7 skenario + 7 screenshot aktual) menunjukkan seluruh fitur berjalan tanpa error.  
  
---  
**9. Repository GitHub**  
- **URL Repository:** [https://github.com/aladlhuu-hdp/praktikum-web-2401020015](https://github.com/aladlhuu-hdp/praktikum-web-2401020015 "https://github.com/aladlhuu-hdp/praktikum-web-2401020015")  
- **URL Branch `praktikum-7`:** [https://github.com/aladlhuu-hdp/praktikum-web-2401020015/tree/praktikum-7](https://github.com/aladlhuu-hdp/praktikum-web-2401020015/tree/praktikum-7 "https://github.com/aladlhuu-hdp/praktikum-web-2401020015/tree/praktikum-7")  
