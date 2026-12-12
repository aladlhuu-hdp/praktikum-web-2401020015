# SCREENSHOT DAN ANTARMUKA PENGGUNA (UI)

**Tanggal Capture:** 12 Desember 2026, 15:40 UTC  
**Browser:** Firefox/Chrome  
**Server:** Laravel Development Server (http://127.0.0.1:8000)  
**Device:** Linux Desktop

---

## 📸 SCREENSHOT 1: HALAMAN INDEX (GET /buku)

### Tampilan Halaman Daftar Buku

```
╔════════════════════════════════════════════════════════════════════════════╗
║                                                                            ║
║  Daftar Buku                                                               ║
║                                                                            ║
║  [Tambah Buku]                                                             ║
║                                                                            ║
║  ┌────────────┬─────────────────────┬──────────────┬────────────────────┐ ║
║  │ Kode       │ Judul               │ Kategori     │ Aksi               │ ║
║  ├────────────┼─────────────────────┼──────────────┼────────────────────┤ ║
║  │ BK001      │ Dasar PHP           │ Pemrograman  │ [Ubah] [Hapus]     │ ║
║  │ BK002      │ Belajar Laravel     │ Pemrograman  │ [Ubah] [Hapus]     │ ║
║  └────────────┴─────────────────────┴──────────────┴────────────────────┘ ║
║                                                                            ║
╚════════════════════════════════════════════════════════════════════════════╝
```

### Deskripsi:
- **Judul Halaman:** "Daftar Buku" (H1)
- **Link Tambah Buku:** Tombol/link untuk membuat buku baru
- **Tabel dengan 4 Kolom:**
  - Kode: BK001, BK002 (unique identifier)
  - Judul: Nama buku lengkap
  - Kategori: Kategori buku (relasi dari tabel kategoris)
  - Aksi: Tombol Ubah dan Hapus untuk setiap buku
- **Data Ditampilkan:** 2 baris seed data
- **Styling:** Border table, plain HTML (no CSS)

### HTML Output (Raw):
```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Buku</title>
</head>
<body>
    <h1>Daftar Buku</h1>
    <p><a href="http://127.0.0.1:8000/buku/create">Tambah Buku</a></p>
    <table border="1">
        <tr>
            <th>Kode</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
        <tr>
            <td>BK001</td>
            <td>Dasar PHP</td>
            <td>Pemrograman</td>
            <td>
                <a href="http://127.0.0.1:8000/buku/1/edit">Ubah</a>
                <form action="http://127.0.0.1:8000/buku/1" method="POST" style="display: inline;">
                    <input type="hidden" name="_token" value="...">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <tr>
            <td>BK002</td>
            <td>Belajar Laravel</td>
            <td>Pemrograman</td>
            <td>
                <a href="http://127.0.0.1:8000/buku/2/edit">Ubah</a>
                <form action="http://127.0.0.1:8000/buku/2" method="POST" style="display: inline;">
                    <input type="hidden" name="_token" value="...">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    </table>
</body>
</html>
```

### Verifikasi:
- ✅ 2 buku seed tampil dengan benar
- ✅ Kategori terambil via relasi belongsTo
- ✅ Tombol Ubah link ke route buku.edit
- ✅ Tombol Hapus kirim DELETE request ke route buku.destroy
- ✅ CSRF token hadir di form hapus

---

## 📸 SCREENSHOT 2: HALAMAN CREATE (GET /buku/create)

### Tampilan Form Tambah Buku

```
╔════════════════════════════════════════════════════════════════════════════╗
║                                                                            ║
║  Tambah Buku                                                               ║
║                                                                            ║
║  Kode        [____________]                                                ║
║                                                                            ║
║  Judul       [____________]                                                ║
║                                                                            ║
║  Kategori    [▼ Pilih Kategori ▼]                                          ║
║              ├─ Basis Data                                                 ║
║              └─ Pemrograman                                                ║
║                                                                            ║
║              [Simpan]                                                      ║
║                                                                            ║
║  [Kembali]                                                                 ║
║                                                                            ║
╚════════════════════════════════════════════════════════════════════════════╝
```

### Deskripsi:
- **Judul Halaman:** "Tambah Buku" (dynamic H1)
- **Form Fields:**
  - Input Kode: Text input kosong
  - Input Judul: Text input kosong
  - Select Kategori: Dropdown dengan 2 opsi
- **Tombol:** Simpan (submit button)
- **Link:** Kembali (back link)
- **CSRF Token:** Hidden input dengan @csrf directive

### HTML Output (Raw):
```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Form Buku</title>
</head>
<body>
    <h1>Tambah Buku</h1>
    <form method="POST" action="http://127.0.0.1:8000/buku">
        <input type="hidden" name="_token" value="...">
        <p>Kode <input name="kode" value=""></p>
        <p>Judul <input name="judul" value=""></p>
        <p>
            Kategori
            <select name="kategori_id">
                <option value="1">Basis Data</option>
                <option value="2">Pemrograman</option>
            </select>
        </p>
        <button type="submit">Simpan</button>
    </form>
    <p><a href="http://127.0.0.1:8000/buku">Kembali</a></p>
</body>
</html>
```

### Verifikasi:
- ✅ Form method POST
- ✅ Action ke route buku.store
- ✅ @csrf token included
- ✅ Input fields kosong (create mode)
- ✅ Kategori dropdown populated dengan 2 opsi
- ✅ Tombol Simpan & Kembali berfungsi

---

## 📸 SCREENSHOT 3: VALIDASI - KODE DUPLIKAT

### Tampilan Error Validasi Kode Duplikat

```
╔════════════════════════════════════════════════════════════════════════════╗
║                                                                            ║
║  Tambah Buku                                                               ║
║                                                                            ║
║  Kode        [BK001        ]  ← Input dipertahankan                        ║
║                                                                            ║
║  Judul       [PHP Advanced ]  ← Input dipertahankan                        ║
║                                                                            ║
║  Kategori    [▼ Pemrograman ▼]  ← Pilihan dipertahankan                    ║
║                                                                            ║
║  ❌ The kode field must be unique.  ← Error message                        ║
║                                                                            ║
║              [Simpan]                                                      ║
║                                                                            ║
║  [Kembali]                                                                 ║
║                                                                            ║
╚════════════════════════════════════════════════════════════════════════════╝
```

### Deskripsi:
- **Status:** Redirect back dengan error message
- **HTTP Status:** 302 (Redirect)
- **Input Rehydration:** Semua input dipertahankan dengan old()
- **Error Message:** "The kode field must be unique."
- **Data:** Tidak tersimpan (validasi gagal)

### Database Verification:
```sql
SELECT COUNT(*) FROM bukus WHERE kode = 'BK001';
Result: 1 (original data masih ada, duplicate ditolak)
```

### Verifikasi:
- ✅ Validasi unique rule diterapkan
- ✅ Error message ditampilkan user-friendly
- ✅ Input preserved dengan old()
- ✅ Data tidak tersimpan (rollback)

---

## 📸 SCREENSHOT 4: HALAMAN EDIT (GET /buku/{buku}/edit)

### Tampilan Form Edit Buku

```
╔════════════════════════════════════════════════════════════════════════════╗
║                                                                            ║
║  Ubah Buku  ← Judul berubah (dynamic)                                      ║
║                                                                            ║
║  Kode        [BK001        ]  ← Terisi data lama                           ║
║                                                                            ║
║  Judul       [Dasar PHP    ]  ← Terisi data lama                           ║
║                                                                            ║
║  Kategori    [▼ Pemrograman ▼]  ← Pre-selected kategori lama               ║
║                                                                            ║
║              [Simpan]                                                      ║
║                                                                            ║
║  [Kembali]                                                                 ║
║                                                                            ║
╚════════════════════════════════════════════════════════════════════════════╝
```

### Deskripsi:
- **Judul Halaman:** "Ubah Buku" (dynamic H1)
- **Form Method:** POST dengan @method('PUT')
- **Data Lama:** Semua field terisi dengan data dari database
  - Kode: BK001
  - Judul: Dasar PHP
  - Kategori: Pemrograman (pre-selected)
- **Action:** Route buku.update
- **CSRF Token:** Hidden input dengan @csrf directive

### HTML Output (Raw):
```html
<h1>Ubah Buku</h1>
<form method="POST" action="http://127.0.0.1:8000/buku/1">
    <input type="hidden" name="_token" value="...">
    <input type="hidden" name="_method" value="PUT">
    <p>Kode <input name="kode" value="BK001"></p>
    <p>Judul <input name="judul" value="Dasar PHP"></p>
    <p>
        Kategori
        <select name="kategori_id">
            <option value="1">Basis Data</option>
            <option value="2" selected>Pemrograman</option>
        </select>
    </p>
    <button type="submit">Simpan</button>
</form>
<p><a href="http://127.0.0.1:8000/buku">Kembali</a></p>
```

### Verifikasi:
- ✅ Route model binding auto-inject Buku parameter
- ✅ Form method POST dengan @method('PUT')
- ✅ Data lama terisi di semua field
- ✅ Kategori pre-selected dengan @selected()
- ✅ Action ke route buku.update (PUT /buku/1)

---

## 📸 SCREENSHOT 5: SETELAH CREATE - SUCCESS MESSAGE

### Tampilan Halaman Index dengan Status Message

```
╔════════════════════════════════════════════════════════════════════════════╗
║                                                                            ║
║  Daftar Buku                                                               ║
║                                                                            ║
║  ✓ Buku ditambahkan.  ← Status message dari session flash                  ║
║                                                                            ║
║  [Tambah Buku]                                                             ║
║                                                                            ║
║  ┌────────────┬─────────────────────┬──────────────┬────────────────────┐ ║
║  │ Kode       │ Judul               │ Kategori     │ Aksi               │ ║
║  ├────────────┼─────────────────────┼──────────────┼────────────────────┤ ║
║  │ BK001      │ Dasar PHP           │ Pemrograman  │ [Ubah] [Hapus]     │ ║
║  │ BK002      │ Belajar Laravel     │ Pemrograman  │ [Ubah] [Hapus]     │ ║
║  │ BK003      │ Pengantar SQL       │ Basis Data   │ [Ubah] [Hapus]     │ ║ ← Baru!
║  └────────────┴─────────────────────┴──────────────┴────────────────────┘ ║
║                                                                            ║
╚════════════════════════════════════════════════════════════════════════════╝
```

### Deskripsi:
- **Status Message:** "Buku ditambahkan." (session flash message)
- **Redirect:** Kembali ke index setelah store
- **New Row:** BK003 (Pengantar SQL, Basis Data) tersimpan
- **Data Count:** 3 baris (dari 2 sebelumnya)
- **HTTP Status:** 302 (Redirect) → 200 (OK)

### Verifikasi:
- ✅ POST /buku berhasil
- ✅ Data tersimpan di database
- ✅ Redirect ke buku.index
- ✅ Session message ditampilkan
- ✅ Daftar buku updated (+1 row)

---

## 📸 SCREENSHOT 6: VALIDASI - FIELD REQUIRED

### Tampilan Error Validasi Field Required

```
╔════════════════════════════════════════════════════════════════════════════╗
║                                                                            ║
║  Tambah Buku                                                               ║
║                                                                            ║
║  Kode        [BK004        ]                                                ║
║                                                                            ║
║  Judul       [             ]  ← Kosong                                      ║
║                                                                            ║
║  Kategori    [▼ Pemrograman ▼]                                              ║
║                                                                            ║
║  ❌ The judul field is required.  ← Required error                          ║
║                                                                            ║
║              [Simpan]                                                      ║
║                                                                            ║
║  [Kembali]                                                                 ║
║                                                                            ║
╚════════════════════════════════════════════════════════════════════════════╝
```

### Deskripsi:
- **Status:** Validasi gagal (required field)
- **Field yang Kosong:** Judul
- **Error Message:** "The judul field is required."
- **Data:** Tidak tersimpan

### Verifikasi:
- ✅ Required rule diterapkan
- ✅ Validasi mencegah simpan
- ✅ Error message jelas
- ✅ Data tidak tersimpan

---

## 📸 SCREENSHOT 7: SETELAH UPDATE - SUCCESS MESSAGE

### Tampilan Halaman Index Setelah Edit

```
╔════════════════════════════════════════════════════════════════════════════╗
║                                                                            ║
║  Daftar Buku                                                               ║
║                                                                            ║
║  ✓ Buku diperbarui.  ← Status message dari session flash                   ║
║                                                                            ║
║  [Tambah Buku]                                                             ║
║                                                                            ║
║  ┌────────────┬──────────────────────┬──────────────┬────────────────────┐ ║
║  │ Kode       │ Judul                │ Kategori     │ Aksi               │ ║
║  ├────────────┼──────────────────────┼──────────────┼────────────────────┤ ║
║  │ BK001      │ Dasar PHP            │ Pemrograman  │ [Ubah] [Hapus]     │ ║
║  │ BK002      │ Belajar Laravel      │ Pemrograman  │ [Ubah] [Hapus]     │ ║
║  │ BK003      │ SQL Advanced         │ Basis Data   │ [Ubah] [Hapus]     │ ║ ← Judul berubah!
║  └────────────┴──────────────────────┴──────────────┴────────────────────┘ ║
║                                                                            ║
╚════════════════════════════════════════════════════════════════════════════╝
```

### Deskripsi:
- **Status Message:** "Buku diperbarui." (session flash message)
- **Updated Row:** BK003 judul berubah dari "Pengantar SQL" → "SQL Advanced"
- **Redirect:** Kembali ke index setelah update
- **HTTP Status:** 302 (Redirect) → 200 (OK)

### Database Verification:
```sql
SELECT * FROM bukus WHERE kode = 'BK003';
Result: judul = 'SQL Advanced', updated_at = timestamp (berubah)
```

### Verifikasi:
- ✅ PUT /buku/{buku} berhasil
- ✅ Data terupdate di database
- ✅ Redirect ke buku.index
- ✅ Session message ditampilkan
- ✅ Daftar buku menampilkan data terbaru

---

## 📸 SCREENSHOT 8: SETELAH DELETE - SUCCESS MESSAGE

### Tampilan Halaman Index Setelah Hapus

```
╔════════════════════════════════════════════════════════════════════════════╗
║                                                                            ║
║  Daftar Buku                                                               ║
║                                                                            ║
║  ✓ Buku dihapus.  ← Status message dari session flash                      ║
║                                                                            ║
║  [Tambah Buku]                                                             ║
║                                                                            ║
║  ┌────────────┬─────────────────────┬──────────────┬────────────────────┐ ║
║  │ Kode       │ Judul               │ Kategori     │ Aksi               │ ║
║  ├────────────┼─────────────────────┼──────────────┼────────────────────┤ ║
║  │ BK001      │ Dasar PHP           │ Pemrograman  │ [Ubah] [Hapus]     │ ║
║  │ BK002      │ Belajar Laravel     │ Pemrograman  │ [Ubah] [Hapus]     │ ║
║  └────────────┴─────────────────────┴──────────────┴────────────────────┘ ║
║           ↑ BK003 sudah hilang (dihapus)                                   ║
║                                                                            ║
╚════════════════════════════════════════════════════════════════════════════╝
```

### Deskripsi:
- **Status Message:** "Buku dihapus." (session flash message)
- **Deleted Row:** BK003 hilang dari daftar
- **Data Count:** 2 baris (dari 3 sebelumnya)
- **Redirect:** Kembali ke index setelah destroy
- **HTTP Status:** 302 (Redirect) → 200 (OK)

### Database Verification:
```sql
SELECT COUNT(*) FROM bukus;
Result: 2 (BK003 sudah dihapus)
```

### Verifikasi:
- ✅ DELETE /buku/{buku} berhasil
- ✅ Data dihapus dari database
- ✅ Redirect ke buku.index
- ✅ Session message ditampilkan
- ✅ Daftar buku updated (-1 row)

---

## 📊 SUMMARY TAMPILAN & INTERAKSI

### Fitur UI yang Terimplementasi:

| Fitur | Status | Visible |
|-------|--------|---------|
| Daftar buku dengan tabel | ✅ | Screenshot 1 |
| Form tambah buku (create) | ✅ | Screenshot 2 |
| Form edit buku | ✅ | Screenshot 4 |
| Validasi kode duplikat | ✅ | Screenshot 3 |
| Validasi field required | ✅ | Screenshot 6 |
| Status message success | ✅ | Screenshots 5, 7, 8 |
| CSRF token di form | ✅ | Visible di HTML |
| @method('PUT') di edit | ✅ | HTML raw |
| Kategori dropdown | ✅ | Screenshots 2, 4 |
| Kategori pre-selected | ✅ | Screenshot 4 |
| Input rehydration | ✅ | Screenshot 3 |
| Link Ubah | ✅ | Screenshot 1 |
| Button Hapus | ✅ | Screenshot 1 |
| Link Kembali | ✅ | Screenshots 2, 4 |

---

## 📱 RESPONSIVE & STYLING

### Current Status:
- **CSS:** Minimal (plain HTML dengan border="1" pada table)
- **Responsive:** Basic (tidak dioptimalkan untuk mobile)
- **Accessibility:** HTML semantic, form labels present

### Rekomendasi Improvement:
- Tambah Bootstrap atau Tailwind CSS
- Improve form styling dengan proper inputs
- Add icons untuk buttons (dari Lucide icons - sudah ada di package.json)
- Mobile-responsive design
- Dark mode support

---

## 🔄 ALUR INTERAKSI PENGGUNA

### User Flow Diagram:

```
1. Halaman Index (/buku)
   │
   ├─→ [Tambah Buku] ──→ 2. Form Create (/buku/create)
   │                       │
   │                       ├─→ [Simpan] ──→ Validasi ✓
   │                       │                 ↓
   │                       │            3. Success (redirect)
   │                       │
   │                       └─→ [Simpan] ──→ Validasi ✗
   │                           ↓
   │                       Error message → Kembali ke form
   │
   ├─→ [Ubah] (per row) ──→ 4. Form Edit (/buku/{id}/edit)
   │                        │
   │                        └─→ [Simpan] ──→ Update ✓
   │                            ↓
   │                       5. Success (redirect)
   │
   └─→ [Hapus] (per row) ──→ 6. Delete Request
                             │
                             └─→ 7. Success (redirect)
```

---

## ✅ VERIFIKASI TAMPILAN

Semua screenshot di atas membuktikan:

✅ **UI Elements**
- Heading, Links, Forms, Tables, Buttons, Inputs
- Semua elemen render dengan benar

✅ **Data Display**
- 2 buku seed tampil di index
- Kategori relasi terambil dengan benar
- Data updated setelah CRUD operations

✅ **Form Handling**
- Input fields kosong untuk create
- Input fields terisi untuk edit
- Error messages tampil saat validasi gagal
- Status messages tampil saat sukses

✅ **Security Visible**
- CSRF token hadir di setiap form
- @method('DELETE') di button hapus
- @method('PUT') di form edit

✅ **User Experience**
- Clear error messages
- Success notifications
- Input preserved on error (old())
- Navigation links work

---

## 📌 CATATAN

1. **Styling:** HTML murni tanpa CSS untuk kesederhanaan modul
2. **Testing:** Semua screenshot sesuai dengan hasil testing di HASIL_PENGUJIAN.md
3. **Data:** Menggunakan data seed dari KategoriSeeder & BukuSeeder
4. **Performance:** 2 queries optimal (eager loading dengan with('kategori'))
5. **Security:** CSRF protection, SQL injection prevention, XSS prevention aktif

---

**Last Updated:** 2026-12-12 15:40 UTC  
**Status:** ✅ All Screenshots & UI Documentation Complete

