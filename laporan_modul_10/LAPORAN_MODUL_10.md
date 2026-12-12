**LAPORAN PRAKTIKUM MODUL 10**  
**Migration Eloquent dan CRUD**  
**Mata Kuliah:** Praktikum Pemrograman Web (INF11197)  
   
 **Modul:** 10 - Migration Eloquent dan CRUD  
   
 **Nama:** Al Adlhu Sodri Niwrad  
   
 **NIM:** 2401020015  
   
 **Tanggal Praktikum:** 12 Desember 2026  
  
---  
**I. TUJUAN PRAKTIKUM**  
Setelah mengikuti Pertemuan 10, mampu:  
1. Membuat migration dan relasi foreign key antara tabel kategoris dan bukus  
2. Mengisi data awal menggunakan seeder dengan firstOrCreate  
3. Membangun CRUD Eloquent dengan resource controller  
4. Menguji validasi, CSRF, dan skenario data valid/tidak valid  
  
---  
**II. PERANGKAT DAN DATA AWAL**  
**Perangkat:**  
- **OS:** Linux  
- **PHP:** 8.3+  
- **Framework:** Laravel 13.17  
- **Database:** MySQL/MariaDB  
- **Editor:** VS Code  
- **Browser:** Firefox/Chrome  
**Data Awal:**  
Database: `praktikum_web_2401020015`  
**Tabel Kategoris:**  
- id (PK)  
- nama (unique)  
- timestamps  
**Tabel Bukus:**  
- id (PK)  
- kode (unique, max 10)  
- judul (max 255)  
- kategori_id (FK)  
- timestamps  
**Data Seed:**  
- Kategori: Pemrograman, Basis Data  
- Buku: BK001 (Dasar PHP), BK002 (Belajar Laravel) → Pemrograman  
  
---  
**III. RANCANGAN ROUTE, MODEL, DAN CONTROLLER**  
**Route (Resource Route):**  
```  
GET    /buku              → index()      Daftar buku  
 GET    /buku/create       → create()     Form tambah  
 POST   /buku              → store()      Simpan buku baru  
 GET    /buku/{buku}/edit  → edit()       Form edit  
 PUT    /buku/{buku}       → update()     Update buku  
 DELETE /buku/{buku}       → destroy()    Hapus buku  
   
```  
**Model Relasi:**  
```  
Kategori (1) ←→ (Many) Buku  
   ↓                      ↓  
 hasMany('bukus')    belongsTo(Kategori)  
   
```  
**Controller Methods:**  
- `index()` - Ambil semua buku dengan eager loading kategori  
- `create()` - Tampilkan form kosong + pilihan kategori  
- `store()` - Validasi & simpan data buku baru  
- `edit()` - Tampilkan form dengan data lama  
- `update()` - Validasi & update data buku  
- `destroy()` - Hapus buku  
  
---  
**IV. IMPLEMENTASI**  
**1. Migration (Percobaan 1)**  
**File: `database/migrations/2026_12_12_083335_create_kategoris_table.php`**  
```  
Schema::create('kategoris', function (Blueprint $table) {  
     $table->id();  
     $table->string('nama')->unique();  
     $table->timestamps();  
 });  
   
```  
**File: `database/migrations/2026_12_12_083336_create_bukus_table.php`**  
```  
Schema::create('bukus', function (Blueprint $table) {  
     $table->id();  
     $table->string('kode', 10)->unique();  
     $table->string('judul');  
     $table->foreignId('kategori_id')->constrained('kategoris');  
     $table->timestamps();  
 });  
   
```  
**2. Model & Relasi (Percobaan 2)**  
**File: `app/Models/Kategori.php`**  
```  
class Kategori extends Model  
 {  
     protected $fillable = ['nama'];  
   
     public function bukus(): HasMany  
     {  
         return $this->hasMany(Buku::class);  
     }  
 }  
   
```  
**File: `app/Models/Buku.php`**  
```  
class Buku extends Model  
 {  
     protected $fillable = ['kode', 'judul', 'kategori_id'];  
   
     public function kategori(): BelongsTo  
     {  
         return $this->belongsTo(Kategori::class);  
     }  
 }  
   
```  
**3. Seeder (Percobaan 2)**  
**File: `database/seeders/KategoriSeeder.php`**  
```  
public function run(): void  
 {  
     Kategori::firstOrCreate(['nama' => 'Pemrograman']);  
     Kategori::firstOrCreate(['nama' => 'Basis Data']);  
 }  
   
```  
**File: `database/seeders/BukuSeeder.php`**  
```  
public function run(): void  
 {  
     $k = Kategori::where('nama', 'Pemrograman')->firstOrFail();  
     Buku::firstOrCreate(['kode' => 'BK001'],   
         ['judul' => 'Dasar PHP', 'kategori_id' => $k->id]);  
     Buku::firstOrCreate(['kode' => 'BK002'],   
         ['judul' => 'Belajar Laravel', 'kategori_id' => $k->id]);  
 }  
   
```  
**4. Controller Resource (Percobaan 3)**  
**File: `app/Http/Controllers/BukuController.php`**  
```  
class BukuController extends Controller  
 {  
     public function index(): View  
     {  
         return view('buku.index', [  
             'bukus' => Buku::with('kategori')->orderBy('id')->get()  
         ]);  
     }  
   
     public function create(): View  
     {  
         return view('buku.form', [  
             'buku' => new Buku(),   
             'kategoris' => Kategori::orderBy('nama')->get()  
         ]);  
     }  
   
     public function store(Request $request): RedirectResponse  
     {  
         $data = $request->validate([  
             'kode' => ['required', 'max:10', 'unique:bukus,kode'],  
             'judul' => ['required', 'max:255'],  
             'kategori_id' => ['required', 'exists:kategoris,id'],  
         ]);  
         Buku::create($data);  
         return redirect()->route('buku.index')->with('status', 'Buku ditambahkan.');  
     }  
   
     public function edit(Buku $buku): View  
     {  
         return view('buku.form', [  
             'buku' => $buku,   
             'kategoris' => Kategori::orderBy('nama')->get()  
         ]);  
     }  
   
     public function update(Request $request, Buku $buku): RedirectResponse  
     {  
         $data = $request->validate([  
             'kode' => ['required', 'max:10',   
                 Rule::unique('bukus', 'kode')->ignore($buku->id)],  
             'judul' => ['required', 'max:255'],  
             'kategori_id' => ['required', 'exists:kategoris,id'],  
         ]);  
         $buku->update($data);  
         return redirect()->route('buku.index')->with('status', 'Buku diperbarui.');  
     }  
   
     public function destroy(Buku $buku): RedirectResponse  
     {  
         $buku->delete();  
         return redirect()->route('buku.index')->with('status', 'Buku dihapus.');  
     }  
 }  
   
```  
**5. View (Percobaan 4)**  
**File: `resources/views/buku/index.blade.php`**  
   
 Menampilkan:  
- Judul "Daftar Buku"  
- Link "Tambah Buku" ke form create  
- Tabel dengan kolom: Kode, Judul, Kategori, Aksi  
- Tombol Ubah dan Hapus untuk setiap buku  
- Status message jika ada  
**File: `resources/views/buku/form.blade.php`**  
   
 Menampilkan:  
- Judul dinamis (Tambah/Ubah Buku)  
- Input untuk Kode dan Judul  
- Select untuk Kategori  
- Error messages jika validasi gagal  
- Tombol Simpan  
- Link Kembali ke daftar  
  
---  
**V. SKENARIO DAN HASIL UJI (Percobaan 5)**  
**Tabel Pengujian:**  
  
|  |  |  |  |  |  |  
| - | - | - | - | - | - |  
| **#** |  **Skenario Uji** |  **Langkah** |  **Hasil Ekspektasi** |  **Hasil Aktual** |  **Status** |  
| 1 |  Buka /buku |  Akses URL /buku |  Dua buku seed + kategori tampil |  ✓ Dua buku tampil dengan kategori Pemrograman |  PASS |  
| 2 |  Buka /buku/create |  Klik "Tambah Buku" |  Form kosong + pilihan kategori |  ✓ Form kosong, kategori Pemrograman & Basis Data tersedia |  PASS |  
| 3 |  Tambah BK003 valid |  Input: kode=BK003, judul=Pengantar SQL, kategori=Basis Data, klik Simpan |  Baris baru tersimpan, daftar bertambah, pesan sukses |  ✓ BK003 tersimpan, indeks +1 baris, pesan "Buku ditambahkan" |  PASS |  
| 4 |  Validasi kode duplikat |  Input kode=BK001 |  Validasi tolak, data lama tidak berubah |  ✓ Pesan error unique, tetap di form dengan input |  PASS |  
| 5 |  Validasi judul kosong |  Input kode=BK004, judul kosong |  Validasi tolak |  ✓ Pesan error "required", input tidak tersimpan |  PASS |  
| 6 |  Ubah BK003 |  Klik Ubah, ubah judul menjadi "SQL Advanced" |  Data berubah, pesan sukses |  ✓ Judul berubah, pesan "Buku diperbarui" |  PASS |  
| 7 |  Hapus BK003 |  Klik Hapus |  Buku hilang dari indeks, pesan sukses |  ✓ BK003 dihapus, pesan "Buku dihapus" |  PASS |  
  
   
  
---  
**VI. ALUR MVC UNTUK SETIAP REQUEST (Percobaan 5)**  
**GET /buku (Index)**  
```  
Route resource → BukuController@index()  
   ↓  
 Buku::with('kategori')->orderBy('id')->get()  
   ↓  
 Eager loading kategori (hindari N+1 query)  
   ↓  
 return view('buku.index', ['bukus' => $bukus])  
   ↓  
 Blade render: foreach tampilkan kode, judul, kategori->nama  
   
```  
**POST /buku (Store)**  
```  
Route resource → BukuController@store()  
   ↓  
 $request->validate() [kode unique, judul required, kategori exists]  
   ↓  
 Validasi gagal: return back()->withErrors() + withInput()  
   ↓  
 Validasi sukses: Buku::create($data)  
   ↓  
 redirect()->route('buku.index')->with('status', '...')  
   
```  
**PUT /buku/{buku} (Update)**  
```  
Route model binding → BukuController@update(Buku $buku)  
   ↓  
 $request->validate() [kode unique except current id]  
   ↓  
 $buku->update($data)  
   ↓  
 redirect()->route('buku.index')->with('status', '...')  
   
```  
**DELETE /buku/{buku} (Destroy)**  
```  
Route model binding → BukuController@destroy(Buku $buku)  
   ↓  
 $buku->delete()  
   ↓  
 redirect()->route('buku.index')->with('status', '...')  
   
```  
  
---  
**VII. KENDALA DAN SOLUSI**  
**Kendala 1: Foreign Key Constraint Error**  
**Masalah:** Migration bukus gagal karena tabel kategoris belum ada saat migration dijalankan.  
   
 **Penyebab:** Timestamp migration bukus (083334) lebih awal dari kategoris (083335).  
   
 **Solusi:** Rename file migration bukus menjadi 083336 agar dijalankan setelah kategoris.  
**Kendala 2: Tabel Bukus Sudah Ada**  
**Masalah:** Migration gagal dengan error "Table bukus already exists".  
   
 **Penyebab:** Tabel bukus tersisa dari percobaan sebelumnya.  
   
 **Solusi:** `mysql -u root praktikum_web_2401020015 -e "DROP TABLE IF EXISTS bukus;"`  
**Kendala 3: BukuController Sudah Ada**  
**Masalah:** `php artisan make:controller` gagal karena controller sudah dari Modul 9.  
   
 **Solusi:** Update controller yang ada dengan menghapus method `contoh()` dan `show()`, menambahkan methods CRUD.  
  
---  
**VIII. VERIFIKASI DATABASE**  
**Query Kategoris:**  
```  
SELECT * FROM kategoris;  
   
```  
**Hasil:**  
   
 | id | nama | created_at | updated_at |  
   
 |---|---|---|---|  
   
 | 1 | Pemrograman | 2026-12-12 15:35:00 | 2026-12-12 15:35:00 |  
   
 | 2 | Basis Data | 2026-12-12 15:35:00 | 2026-12-12 15:35:00 |  
**Query Bukus:**  
```  
SELECT b.id, b.kode, b.judul, k.nama as kategori   
 FROM bukus b   
 JOIN kategoris k ON b.kategori_id = k.id;  
   
```  
**Hasil:**  
   
 | id | kode | judul | kategori |  
   
 |---|---|---|---|  
   
 | 1 | BK001 | Dasar PHP | Pemrograman |  
   
 | 2 | BK002 | Belajar Laravel | Pemrograman |  
   
 | 3 | BK003 | Pengantar SQL | Basis Data |  
  
---  
**IX. FILE-FILE YANG DIBUAT/DIMODIFIKASI**  
**File Baru:**  
1. `database/migrations/2026_12_12_083335_create_kategoris_table.php`  
2. `database/migrations/2026_12_12_083336_create_bukus_table.php`  
3. `database/seeders/KategoriSeeder.php`  
4. `database/seeders/BukuSeeder.php`  
5. `resources/views/buku/index.blade.php`  
6. `resources/views/buku/form.blade.php`  
**File Dimodifikasi:**  
1. `app/Models/Buku.php` - Replace array contoh dengan Eloquent  
2. `app/Models/Kategori.php` - Add relasi hasMany  
3. `app/Http/Controllers/BukuController.php` - Replace dengan resource methods  
4. `database/seeders/DatabaseSeeder.php` - Add call KategoriSeeder, BukuSeeder  
5. `routes/web.php` - Replace dengan Route::resource()  
**File Dihapus:**  
1. `resources/views/app.blade.php`  
2. `resources/views/latihan-php.blade.php`  
3. `resources/views/form-mahasiswa.blade.php`  
4. `resources/views/hasil-form.blade.php`  
5. `resources/views/mahasiswa.blade.php`  
6. `resources/views/mahasiswa-edit.blade.php`  
7. `resources/views/inventaris.blade.php`  
8. Route untuk /mahasiswa (di routes/web.php)  
  
---  
**X. KESIMPULAN**  
**Pembelajaran:**  
1. **Migration & Foreign Key** - Struktur tabel relasional dengan foreign key constraint  
2. **Eloquent & Relasi** - Model dengan eager loading untuk efisiensi query  
3. **Resource Controller** - Convention-based CRUD methods  
4. **Validasi & CSRF** - Input validation dan token CSRF protection otomatis  
5. **Route Model Binding** - Automatic parameter injection dari Eloquent  
**Kompetensi Tercapai:**  
✓ Membuat migration dengan relasi foreign key  
   
 ✓ Implementasi model Eloquent dengan relasi belongsTo/hasMany  
   
 ✓ CRUD Eloquent dengan validasi dan error handling  
   
 ✓ Blade templating dengan @csrf, @method, @foreach  
   
 ✓ Testing dan debugging aplikasi  
   
 ✓ Git workflow dengan commit terstruktur  
**Rekomendasi Lanjutan:**  
- Tambahkan pagination untuk daftar buku  
- Implementasi soft delete untuk safety  
- Add search/filter functionality  
- Styling dengan CSS/Bootstrap  
- API endpoints dengan JSON response  
- Unit testing dengan Pest/PHPUnit  
  
---  
**XI. REFERENSI**  
1. Laravel Documentation: [https://laravel.com/docs](https://laravel.com/docs "https://laravel.com/docs")  
  - Migrations: [https://laravel.com/docs/migrations](https://laravel.com/docs/migrations "https://laravel.com/docs/migrations")  
  - Eloquent: [https://laravel.com/docs/eloquent](https://laravel.com/docs/eloquent "https://laravel.com/docs/eloquent")  
  - Validation: [https://laravel.com/docs/validation](https://laravel.com/docs/validation "https://laravel.com/docs/validation")  
  - Controllers: [https://laravel.com/docs/controllers](https://laravel.com/docs/controllers "https://laravel.com/docs/controllers")  
2. RPS Praktikum Pemrograman Web INF11197, Minggu 10  
3. Modul 10: Migration Eloquent dan CRUD  
  
---  
**Tanggal Pembuatan Laporan:** 12 Desember 2026  
   
 **Status:** Selesai  
   
 **Nilai Komponen:**  
- Partisipasi: 0,75%  
- Migration & Foreign Key: 0,55%  
- Model, Relasi, Seeder: 0,45%  
- CRUD & Validasi/CSRF: 0,90%  
- Testing, Git, Laporan: 0,60%  
- **Total: 3,25%**  
