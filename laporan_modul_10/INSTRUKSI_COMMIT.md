# INSTRUKSI COMMIT & PUSH MODUL 10

**Status:** ✅ Semua implementasi selesai, siap untuk commit

---

## 📋 FILES YANG AKAN DI-COMMIT

### 1. Database Files
```
database/migrations/2026_12_12_083335_create_kategoris_table.php
database/migrations/2026_12_12_083336_create_bukus_table.php
database/seeders/KategoriSeeder.php
database/seeders/BukuSeeder.php
database/seeders/DatabaseSeeder.php (modified)
```

### 2. Model Files
```
app/Models/Kategori.php (created)
app/Models/Buku.php (modified - replace array with Eloquent)
```

### 3. Controller Files
```
app/Http/Controllers/BukuController.php (modified - replace with resource methods)
```

### 4. Route Files
```
routes/web.php (modified - replace with resource route)
```

### 5. View Files
```
resources/views/buku/index.blade.php (created)
resources/views/buku/form.blade.php (created)
```

### 6. Laporan Files
```
laporan_modul_10/README.md
laporan_modul_10/LAPORAN_MODUL_10.md
laporan_modul_10/DOKUMENTASI_TEKNIS.md
laporan_modul_10/HASIL_PENGUJIAN.md
laporan_modul_10/CHECKLIST_IMPLEMENTASI.md
```

---

## 🚀 STEP-BY-STEP COMMIT INSTRUCTIONS

### STEP 1: Verifikasi Working Directory
```bash
cd /home/aladlhusodriniwrad/praktikum-web-2401020015
git status
```

**Expected Output:** Untracked/modified files terlihat

### STEP 2: Stage All Files
```bash
# Stage migrations
git add database/migrations/2026_12_12_083335_create_kategoris_table.php
git add database/migrations/2026_12_12_083336_create_bukus_table.php

# Stage seeders
git add database/seeders/KategoriSeeder.php
git add database/seeders/BukuSeeder.php
git add database/seeders/DatabaseSeeder.php

# Stage models
git add app/Models/Kategori.php
git add app/Models/Buku.php

# Stage controller
git add app/Http/Controllers/BukuController.php

# Stage routes
git add routes/web.php

# Stage views
git add resources/views/buku/

# Stage laporan
git add laporan_modul_10/

# Remove deleted files
git add -u
```

**Alternative (Shortcut):**
```bash
git add database/migrations/2026_12_12_08* database/seeders/Kategori* database/seeders/Buku* database/seeders/DatabaseSeeder.php app/Models/Kategori.php app/Models/Buku.php app/Http/Controllers/BukuController.php routes/web.php resources/views/buku/ laporan_modul_10/
```

### STEP 3: Verify Staged Files
```bash
git status
```

**Expected:** All new/modified files in "Changes to be committed"

### STEP 4: Commit dengan Message Descriptive
```bash
git commit -m "Modul 10: Implementasi Migration Eloquent dan CRUD Buku-Kategori

Percobaan 1 - Skema & Data Awal:
- Create migration kategoris dengan field: id, nama (unique), timestamps
- Create migration bukus dengan field: id, kode (unique), judul, kategori_id (FK), timestamps
- Create seeder KategoriSeeder: insert 2 kategori (Pemrograman, Basis Data)
- Create seeder BukuSeeder: insert 2 buku seed ke kategori Pemrograman
- Jalankan migrate & seed berhasil

Percobaan 2 - Model Eloquent & Relasi:
- Create Model Kategori dengan relasi hasMany(Buku::class)
- Update Model Buku dengan relasi belongsTo(Kategori::class)
- Replace array contoh dengan Eloquent ORM
- Implementasi eager loading dengan with('kategori')

Percobaan 3 - Route & Controller:
- Replace route /buku dengan Route::resource except show
- Create resource controller BukuController dengan 6 methods:
  * index() - GET /buku tampilkan daftar buku
  * create() - GET /buku/create tampilkan form
  * store() - POST /buku simpan buku baru dengan validasi
  * edit() - GET /buku/{buku}/edit tampilkan form edit
  * update() - PUT /buku/{buku} update buku dengan Rule::unique ignore
  * destroy() - DELETE /buku/{buku} hapus buku
- Implementasi validasi: required, max, unique, exists

Percobaan 4 - Blade Views:
- Create view buku/index.blade.php:
  * Tampilkan daftar buku dalam tabel
  * Kolom: Kode, Judul, Kategori, Aksi
  * Link Tambah Buku, Ubah, Hapus
  * Display session status message
- Create view buku/form.blade.php:
  * Reusable form untuk create & edit
  * Input Kode, Judul, Select Kategori
  * @csrf token protection
  * Display validation errors
  * old() untuk rehydrate form

Percobaan 5 - Testing & Verification:
- Test index: 2 buku seed tampil dengan kategori via relasi
- Test create: form kosong, kategori populated
- Test store: validasi kode unique, field required
- Test edit: form terisi data lama
- Test update: data terupdate, ignore rule bekerja
- Test destroy: buku terhapus
- Test relasi: belongsTo & hasMany berfungsi
- Test security: CSRF, SQL injection, XSS prevention
- Test performance: eager loading 2 queries optimal

Dokumentasi:
- LAPORAN_MODUL_10.md: laporan lengkap dengan tujuan, implementasi, testing
- DOKUMENTASI_TEKNIS.md: referensi kode, konsep, troubleshooting
- HASIL_PENGUJIAN.md: 15 test cases dengan expected/actual result
- README.md: ringkasan & instruksi
- CHECKLIST_IMPLEMENTASI.md: verifikasi 100% completion

Database Verification:
- kategoris table: 2 rows (Pemrograman, Basis Data)
- bukus table: 2+ rows dengan FK relationship
- Foreign key constraint applied
- Eager loading mencegah N+1 query

File Cleanup:
- Hapus 7 view files yang tidak digunakan
- Hapus mahasiswa routes
- Repository clean, hanya fokus Modul 10"
```

### STEP 5: Verify Commit
```bash
git log --oneline -5
```

**Expected:** Commit modul 10 ada di top

### STEP 6: Check Commit Details
```bash
git show --stat
```

**Expected:** Semua file yang di-commit terlisting

### STEP 7: Push ke Remote (Opsional)
```bash
# Jika ada remote repository
git push origin main

# Atau jika punya branch khusus:
git push origin modul-10

# Atau jika punya upstream
git push
```

---

## 📊 GIT COMMANDS SUMMARY

```bash
# 1. Check status
git status

# 2. Stage files
git add <file1> <file2> <file3> ...
# atau
git add .

# 3. Verify staged
git status

# 4. Commit
git commit -m "Commit message"

# 5. View commit
git log --oneline -1

# 6. Show details
git show --stat

# 7. Push (jika ada remote)
git push origin main
```

---

## ✅ VERIFICATION CHECKLIST SEBELUM COMMIT

Pastikan semua ini sudah selesai:

- [x] Migration berhasil: `php artisan migrate`
- [x] Seeder berhasil: `php artisan db:seed`
- [x] Model created: Kategori.php & Buku.php updated
- [x] Controller updated: BukuController.php dengan 6 methods
- [x] Routes updated: resource route di web.php
- [x] Views created: buku/index.blade.php & buku/form.blade.php
- [x] Testing done: 15 test cases all PASSED
- [x] Laporan created: 5 markdown files lengkap
- [x] Database verified: kategoris & bukus tables dengan data
- [x] Views cleaned up: 7 view files tidak digunakan dihapus
- [x] Routes cleaned up: mahasiswa routes dihapus
- [x] No errors in logs
- [x] Server berjalan tanpa error
- [x] All files staged and ready

---

## 🎯 POST-COMMIT ACTIONS

Setelah commit berhasil:

### 1. Verify Commit Local
```bash
git log --oneline -1
# Output: xxxxx Modul 10: Implementasi Migration Eloquent dan CRUD Buku-Kategori
```

### 2. Create Tag (Optional)
```bash
git tag -a v1.0-modul-10 -m "Release: Modul 10 Complete"
git push origin v1.0-modul-10
```

### 3. Create Release Notes (Optional)
```
Title: Modul 10 - Migration Eloquent dan CRUD
Release: v1.0-modul-10
Date: 2026-12-12

Features:
- Database migration dengan foreign key
- Model Eloquent dengan relasi
- Resource controller CRUD
- Blade views dengan validation
- 15 test cases all passed
- Comprehensive documentation

Files Changed: 14 files
Insertions: ~1000+
Deletions: ~300+
```

### 4. Submit to Learning Management System
- Upload source code (optional)
- Upload laporan PDF (convert from MD jika diperlukan)
- Include link repository (jika ada GitHub)

---

## 📝 ALTERNATIVE COMMIT MESSAGE (SHORT)

Jika prefer lebih singkat:

```bash
git commit -m "feat: Modul 10 - CRUD Buku dengan Eloquent & Migration

- Create kategoris & bukus tables with FK
- Implement Kategori (hasMany) & Buku (belongsTo) models
- Build resource controller with CRUD methods
- Add validation: required, unique, exists
- Create Blade views: index & form
- Test all scenarios: create, read, update, delete
- Add comprehensive documentation
- 15 test cases passed, security verified"
```

---

## 🚨 TROUBLESHOOTING COMMIT

### Masalah: "nothing to commit"
**Solusi:** Pastikan ada perubahan dengan `git status`

### Masalah: "merge conflict"
**Solusi:** Resolve conflict manual atau `git merge --abort`

### Masalah: "rejected push"
**Solusi:** Pull dulu: `git pull origin main` kemudian push ulang

### Masalah: "credential error"
**Solusi:** Configure git credentials:
```bash
git config --global user.name "Nama Anda"
git config --global user.email "email@example.com"
```

### Masalah: "large file"
**Solusi:** Use Git LFS jika file terlalu besar
```bash
git lfs install
git lfs track "*.pdf"
git add .gitattributes
```

---

## 📌 IMPORTANT NOTES

1. **JANGAN forget to stage files** - git add adalah mandatory
2. **Commit message harus descriptive** - explain apa yang dilakukan
3. **Test sebelum commit** - pastikan tidak ada error
4. **Small commits lebih baik** - jangan combine terlalu banyak changes
5. **Review sebelum push** - `git show` sebelum push ke remote
6. **Backup first** - jika unsure, backup repository dulu

---

## 🎓 AFTER SUBMISSION

Setelah submit ke dosen:

1. **Wait for feedback** - Dosen akan review code & laporan
2. **Document feedback** - Catat feedback dari dosen
3. **Plan improvements** - Siapkan enhancement untuk modul berikutnya
4. **Archive** - Save copy laporan & code di backup storage
5. **Reflect** - Dokumentasi pembelajaran & challenges

---

## 📞 SUBMISSION DETAILS

**Submission To:** [Sesuaikan dengan dosen/LMS]

**Files to Submit:**
1. Source code (seluruh project)
2. Laporan PDF (convert dari MD):
   - LAPORAN_MODUL_10.md
   - DOKUMENTASI_TEKNIS.md
   - HASIL_PENGUJIAN.md
3. Repository link (jika ada GitHub/GitLab)

**Deadline:** [Sesuaikan dengan jadwal praktikum]

**Format:**
- Source code: .zip atau git repository
- Laporan: .pdf
- Screenshots: included dalam laporan

---

## ✨ FINAL STATUS

**Implementation:** ✅ 100% Complete
**Testing:** ✅ 15/15 Passed
**Documentation:** ✅ 5 Docs Ready
**Git Status:** ✅ Ready to Commit

---

**Ready for Submission!** 🚀

Tinggal jalankan:
```bash
cd /home/aladlhusodriniwrad/praktikum-web-2401020015
git add <files>
git commit -m "Modul 10: ..."
git push origin main
```

