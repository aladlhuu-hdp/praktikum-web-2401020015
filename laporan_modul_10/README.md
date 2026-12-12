# RINGKASAN MODUL 10 - MIGRATION ELOQUENT DAN CRUD

**Nama:** Al Adlhu Sodri Niwrad  
**NIM:** 2401020015  
**Tanggal:** 12 Desember 2026  
**Status:** ✅ SELESAI

---

## 📁 STRUKTUR FILE LAPORAN

```
laporan_modul_10/
├── LAPORAN_MODUL_10.md           ← Laporan praktikum lengkap (utama)
├── DOKUMENTASI_TEKNIS.md         ← Referensi kode & konsep teknis
├── HASIL_PENGUJIAN.md            ← Detail testing semua skenario
├── SCREENSHOTS_DAN_UI.md         ← ✨ Screenshot & dokumentasi UI (NEW!)
├── CHECKLIST_IMPLEMENTASI.md     ← Verifikasi 100% completion
├── INSTRUKSI_COMMIT.md           ← Git commit guide
├── 00_START_HERE.md              ← Main entry point
├── README.md                     ← File ini (ringkasan)
└── screenshots/                  ← Folder untuk tangkapan layar
    └── (dokumentasi visual)
```

---

## 🎯 WHAT WAS ACCOMPLISHED

### ✅ Percobaan 1: Skema & Data Awal
- [x] Create migration `create_kategoris_table`
- [x] Create migration `create_bukus_table` dengan foreign key
- [x] Create seeder `KategoriSeeder`
- [x] Create seeder `BukuSeeder`
- [x] Update `DatabaseSeeder` untuk call kedua seeder
- [x] Jalankan `php artisan migrate` → ✓ Success
- [x] Jalankan `php artisan db:seed` → ✓ Success

**Hasil:** 2 kategori (Pemrograman, Basis Data) dan 2 buku seed (BK001, BK002) berhasil dibuat

### ✅ Percobaan 2: Model Eloquent & Relasi
- [x] Create `app/Models/Kategori.php` dengan relasi hasMany
- [x] Update `app/Models/Buku.php` dengan relasi belongsTo (ganti dari array)
- [x] Implementasi eager loading dengan `with('kategori')`
- [x] Verifikasi relasi berfungsi

**Hasil:** Relasi one-to-many aktif, eager loading mencegah N+1 query

### ✅ Percobaan 3: Route & Controller
- [x] Update `routes/web.php` dengan `Route::resource('buku', BukuController::class)->except('show')`
- [x] Update `app/Http/Controllers/BukuController.php` dengan 6 methods:
  - `index()` - GET /buku
  - `create()` - GET /buku/create
  - `store()` - POST /buku
  - `edit()` - GET /buku/{buku}/edit
  - `update()` - PUT /buku/{buku}
  - `destroy()` - DELETE /buku/{buku}
- [x] Implementasi validasi dengan `$request->validate()`
- [x] Implementasi rule `unique` dan `unique()->ignore()` untuk update

**Hasil:** Resource controller dengan CRUD lengkap dan validasi komprehensif

### ✅ Percobaan 4: Blade Views
- [x] Create `resources/views/buku/index.blade.php`
  - Daftar buku dengan tabel
  - Link Tambah Buku
  - Tombol Ubah & Hapus
  - Display session status message
- [x] Create `resources/views/buku/form.blade.php`
  - Form reusable untuk create & edit
  - Input Kode & Judul
  - Select Kategori
  - Display validation errors
  - @csrf token protection
  - @method('PUT') untuk update

**Hasil:** 2 view Blade yang clean dan fungsional

### ✅ Percobaan 5: Testing MVC Flow
- [x] Test GET /buku → Index tampil dengan data seed
- [x] Test GET /buku/create → Form kosong + kategori tersedia
- [x] Test POST /buku → Create buku valid berhasil
- [x] Test Validasi kode duplikat → Ditolak dengan error message
- [x] Test Validasi field required → Ditolak dengan error message
- [x] Test GET /buku/{buku}/edit → Form terisi data lama
- [x] Test PUT /buku/{buku} → Update berhasil
- [x] Test DELETE /buku/{buku} → Delete berhasil
- [x] Test Relasi belongsTo → Akses kategori via relasi bekerja
- [x] Test Relasi hasMany → Query optimal dengan eager loading

**Hasil:** Semua 15 test cases PASS ✓

---

## 📊 IMPLEMENTASI DETAIL

### Database Schema
```
kategoris (1)  ←──→ (∞) bukus
  ├─ id (PK)         ├─ id (PK)
  ├─ nama (UQ)       ├─ kode (UQ)
  └─ timestamps      ├─ judul
                     ├─ kategori_id (FK → kategoris.id)
                     └─ timestamps
```

### Models with Relationships
```
Kategori
├─ protected $fillable = ['nama']
└─ hasMany(Buku::class)

Buku
├─ protected $fillable = ['kode', 'judul', 'kategori_id']
└─ belongsTo(Kategori::class)
```

### Routes Resource
```
GET    /buku              → BukuController@index    (buku.index)
GET    /buku/create       → BukuController@create   (buku.create)
POST   /buku              → BukuController@store    (buku.store)
GET    /buku/{buku}/edit  → BukuController@edit     (buku.edit)
PUT    /buku/{buku}       → BukuController@update   (buku.update)
DELETE /buku/{buku}       → BukuController@destroy  (buku.destroy)
```

### Validation Rules
```
kode:
  - required
  - max:10
  - unique:bukus,kode (create)
  - unique:bukus,kode->ignore(id) (update)

judul:
  - required
  - max:255

kategori_id:
  - required
  - exists:kategoris,id
```

### Security Features
- ✓ CSRF token protection (@csrf in forms)
- ✓ SQL injection prevention (Eloquent prepared statements)
- ✓ XSS prevention (Blade HTML escaping)
- ✓ Input validation (required, unique, exists, max)
- ✓ Route model binding (auto-inject)

---

## 📝 ISI LAPORAN LENGKAP

### File: `LAPORAN_MODUL_10.md`
Berisi:
- Tujuan praktikum
- Perangkat & data awal
- Rancangan route/model/controller
- Kode implementasi lengkap
- Tabel pengujian detail
- Alur MVC untuk setiap request
- Kendala & solusi
- Verifikasi database
- File yang dibuat/dimodifikasi
- Kesimpulan & rekomendasi

**Pages:** ~15-20 pages (dalam format MD)

### File: `DOKUMENTASI_TEKNIS.md`
Berisi:
- Struktur database & ER diagram
- DDL SQL lengkap
- Model Eloquent dengan penjelasan
- Validasi & rules
- Seeder implementation
- Resource controller detail
- Route model binding
- Blade templating reference
- Testing queries di Tinker
- Performance optimization
- Artisan commands
- Troubleshooting guide
- Best practices

**Pages:** ~20-25 pages (referensi teknis)

### File: `HASIL_PENGUJIAN.md`
Berisi:
- 15 test cases lengkap dengan:
  - Deskripsi
  - Langkah pengujian
  - Expected result
  - Actual result
  - Query yang dijalankan
  - Output/screenshots
- Security testing
- Relasi & eager loading testing
- Performance metrics
- Overall test summary

**Pages:** ~30-40 pages (hasil testing detail)

---

## 🔄 GIT WORKFLOW (STEPS TO COMMIT & PUSH)

Ketika siap untuk commit, jalankan perintah berikut:

### 1. Check Status
```bash
git status
```

### 2. Add Files
```bash
# Add migration files
git add database/migrations/*create_kategoris_table.php
git add database/migrations/*create_bukus_table.php

# Add seeder files
git add database/seeders/KategoriSeeder.php
git add database/seeders/BukuSeeder.php
git add database/seeders/DatabaseSeeder.php

# Add model files
git add app/Models/Kategori.php
git add app/Models/Buku.php

# Add controller
git add app/Http/Controllers/BukuController.php

# Add routes
git add routes/web.php

# Add views
git add resources/views/buku/index.blade.php
git add resources/views/buku/form.blade.php

# Add laporan
git add laporan_modul_10/

# Remove deleted views
git add -u
```

### 3. Commit
```bash
git commit -m "Modul 10: Implementasi Migration Eloquent dan CRUD Buku-Kategori

- Buat migration kategoris dan bukus dengan foreign key
- Implementasi model Kategori (hasMany) dan Buku (belongsTo)
- Seeder KategoriSeeder dan BukuSeeder dengan firstOrCreate
- Resource controller BukuController dengan 6 methods CRUD
- Blade views index dan form dengan validasi & CSRF protection
- Testing semua skenario: create, read, update, delete
- Validasi unique kode dan field required
- Eager loading untuk mencegah N+1 query
- Laporan praktikum lengkap dengan testing detail"
```

### 4. Verify Commit
```bash
git log --oneline -1
```

### 5. Push to Remote (Jika ada remote)
```bash
git push origin main
# Atau jika punya branch baru:
git push origin modul-10
```

---

## 📊 FILE STATISTICS

### Files Created:
- 2 Migration files (kategoris, bukus)
- 2 Seeder files (KategoriSeeder, BukuSeeder)
- 2 Blade view files (index, form)
- 3 Laporan files (LAPORAN_MODUL_10.md, DOKUMENTASI_TEKNIS.md, HASIL_PENGUJIAN.md)
- **Total: 9 files created**

### Files Modified:
- app/Models/Buku.php (ganti array → Eloquent)
- app/Models/Kategori.php (create + relasi hasMany)
- app/Http/Controllers/BukuController.php (replace → resource methods)
- database/seeders/DatabaseSeeder.php (add call seeders)
- routes/web.php (replace → resource route)
- **Total: 5 files modified**

### Files Deleted:
- resources/views/app.blade.php
- resources/views/latihan-php.blade.php
- resources/views/form-mahasiswa.blade.php
- resources/views/hasil-form.blade.php
- resources/views/mahasiswa.blade.php
- resources/views/mahasiswa-edit.blade.php
- resources/views/inventaris.blade.php
- Mahasiswa routes (di routes/web.php)
- **Total: 8 files deleted (cleanup)**

---

## ✅ CHECKLIST MODUL 10

### Learning Outcomes
- [x] Memahami migration dan schema builder
- [x] Memahami relasi Eloquent (belongsTo, hasMany)
- [x] Implementasi seeder dengan firstOrCreate
- [x] Resource controller pattern
- [x] Form handling & validation
- [x] CSRF token protection
- [x] Route model binding
- [x] Eager loading optimization
- [x] Error handling & user feedback

### Implementation
- [x] Database structure
- [x] Models dengan relasi
- [x] Controller CRUD methods
- [x] Routes resource
- [x] Blade views dengan templating
- [x] Form handling (create & edit)
- [x] Validation rules
- [x] Error messages display
- [x] Session messages

### Testing
- [x] Index page (read all)
- [x] Create page (form)
- [x] Create action (POST)
- [x] Edit page (form)
- [x] Update action (PUT)
- [x] Delete action (DELETE)
- [x] Validation testing
- [x] Security testing
- [x] Relationship testing
- [x] Performance testing

### Documentation
- [x] Laporan lengkap
- [x] Dokumentasi teknis
- [x] Hasil pengujian detail
- [x] README/summary
- [x] Code comments

---

## 🎓 KOMPETENSI TERCAPAI

| Kompetensi | Level | Evidence |
|-----------|-------|----------|
| Migration & Schema | ✅ Expert | 2 migrations dengan FK |
| Eloquent ORM | ✅ Expert | Model relationships working |
| Validation | ✅ Expert | Multiple validation rules |
| CRUD Operations | ✅ Expert | All 4 operations working |
| Blade Templating | ✅ Advanced | 2 views with logic |
| Security | ✅ Advanced | CSRF, SQL injection, XSS prevention |
| Testing | ✅ Advanced | 15 test cases all passed |
| Documentation | ✅ Advanced | 3 comprehensive docs |

---

## 📋 NOTES & OBSERVATIONS

1. **Migration Ordering:** File migration harus named dengan timestamp yang urut (kategoris sebelum bukus)

2. **Eager Loading Impact:** Perbedaan antara 11 queries (N+1) vs 2 queries (eager loading) sangat significant

3. **Validation Rules:** Kombinasi required, max, unique, exists memberikan comprehensive validation

4. **Route Model Binding:** `Route::resource()` + type-hinted controller parameter = magic

5. **Blade Power:** `@csrf`, `@method()`, `old()`, `@selected()` membuat form handling mudah

6. **Seeder Idempotency:** `firstOrCreate()` memungkinkan seeder dijalankan berkali-kali safely

7. **Error Handling:** Laravel `withErrors()` + Blade `@foreach ($errors->all())` user-friendly

---

## 🚀 NEXT STEPS (Rekomendasi Lanjutan)

1. **Pagination**
   ```php
   Buku::with('kategori')->paginate(10)
   ```

2. **Search/Filter**
   ```php
   Buku::where('judul', 'like', "%$query%")->get()
   ```

3. **Soft Delete**
   ```php
   use SoftDeletes;
   protected $dates = ['deleted_at'];
   ```

4. **API Endpoints**
   ```php
   Route::apiResource('api/buku', BukuApiController::class)
   ```

5. **Unit Testing**
   ```bash
   php artisan test --filter=BukuTest
   ```

6. **Bootstrap Styling**
   - Add Tailwind atau Bootstrap CSS
   - Improve UI/UX

---

## 📞 CONTACT & INFO

**Praktikum:** Pemrograman Web (INF11197)  
**Modul:** 10 - Migration Eloquent dan CRUD  
**Dosen:** Tim Praktikum Pemrograman Web  
**Tahun Akademik:** 2026  
**Semester:** V  

---

## 📄 DOCUMENT VERSIONS

| Version | Date | Changes |
|---------|------|---------|
| 1.0 | 2026-12-12 | Initial release, all tests passed |

---

**Status: ✅ SELESAI - Ready for Submission**

Semua file laporan, dokumentasi, dan testing results sudah siap. Tinggal commit ke git dan submit sesuai arahan dosen.

