# DOKUMENTASI TEKNIS MODUL 10

## 1. STRUKTUR DATABASE

### Entity Relationship Diagram
```
┌─────────────┐           ┌──────────────┐
│  kategoris  │ (1) ←──→ (∞) │    bukus     │
├─────────────┤           ├──────────────┤
│ id (PK)     │           │ id (PK)      │
│ nama        │           │ kode (UQ)    │
│ timestamps  │           │ judul        │
└─────────────┘           │ kategori_id  │
                          │ timestamps   │
                          └──────────────┘
                                ↓
                          Foreign Key
                          REFERENCES kategoris(id)
```

### DDL (Data Definition Language)

**CREATE TABLE kategoris:**
```sql
CREATE TABLE kategoris (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(255) NOT NULL UNIQUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**CREATE TABLE bukus:**
```sql
CREATE TABLE bukus (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  judul VARCHAR(255) NOT NULL,
  kategori_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT bukus_kategori_id_foreign 
    FOREIGN KEY (kategori_id) 
    REFERENCES kategoris(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 2. MODEL ELOQUENT

### Kategori Model
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $fillable = ['nama'];

    // One Kategori has many Bukus
    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class);
    }
}
```

**Usage:**
```php
// Get kategori dengan eager loading bukus
$kategori = Kategori::with('bukus')->find(1);

// Get semua buku kategori
$bukus = $kategori->bukus;

// Eager loading menggunakan with()
$kategoris = Kategori::with('bukus')->get();
```

### Buku Model
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Buku extends Model
{
    protected $fillable = ['kode', 'judul', 'kategori_id'];

    // Many Bukus belongs to One Kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }
}
```

**Usage:**
```php
// Get buku dengan kategori
$buku = Buku::with('kategori')->find(1);

// Access kategori
echo $buku->kategori->nama; // Output: Pemrograman

// Eager loading untuk hindari N+1 query
$bukus = Buku::with('kategori')->get();
foreach ($bukus as $buku) {
    echo $buku->kategori->nama; // 1 query saja, bukan N queries
}
```

---

## 3. VALIDASI DAN RULE

### Validasi untuk Store (Create)
```php
$data = $request->validate([
    'kode' => ['required', 'max:10', 'unique:bukus,kode'],
    'judul' => ['required', 'max:255'],
    'kategori_id' => ['required', 'exists:kategoris,id'],
]);
```

**Penjelasan:**
- `kode` - required (wajib), max 10 karakter, unique di tabel bukus kolom kode
- `judul` - required (wajib), max 255 karakter
- `kategori_id` - required (wajib), must exist di tabel kategoris kolom id

### Validasi untuk Update (Edit)
```php
$data = $request->validate([
    'kode' => [
        'required',
        'max:10',
        Rule::unique('bukus', 'kode')->ignore($buku->id)
    ],
    'judul' => ['required', 'max:255'],
    'kategori_id' => ['required', 'exists:kategoris,id'],
]);
```

**Penjelasan:**
- `ignore($buku->id)` - Izinkan kode yang sama untuk buku ini saat update
- Contoh: Jika BK001 sudah ada, saat edit BK001 jangan error (hanya error jika ada BK001 lain)

---

## 4. SEEDER (DATA AWAL)

### KategoriSeeder
```php
<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate: insert jika belum ada, skip jika sudah ada
        Kategori::firstOrCreate(['nama' => 'Pemrograman']);
        Kategori::firstOrCreate(['nama' => 'Basis Data']);
    }
}
```

### BukuSeeder
```php
<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil kategori Pemrograman
        $k = Kategori::where('nama', 'Pemrograman')->firstOrFail();
        
        // Insert buku dengan kategori
        Buku::firstOrCreate(
            ['kode' => 'BK001'],
            ['judul' => 'Dasar PHP', 'kategori_id' => $k->id]
        );
        
        Buku::firstOrCreate(
            ['kode' => 'BK002'],
            ['judul' => 'Belajar Laravel', 'kategori_id' => $k->id]
        );
    }
}
```

### DatabaseSeeder (Main Seeder)
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Call seeders dalam urutan yang benar
        // KategoriSeeder harus jalan terlebih dahulu
        $this->call([
            KategoriSeeder::class,
            BukuSeeder::class
        ]);
    }
}
```

**Eksekusi:**
```bash
php artisan migrate      # Jalankan migration
php artisan db:seed      # Jalankan seeder
```

---

## 5. RESOURCE CONTROLLER

### BukuController Methods

```php
<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    // GET /buku - Tampilkan daftar semua buku
    public function index(): View
    {
        return view('buku.index', [
            'bukus' => Buku::with('kategori')->orderBy('id')->get()
        ]);
    }

    // GET /buku/create - Tampilkan form tambah buku
    public function create(): View
    {
        return view('buku.form', [
            'buku' => new Buku(),
            'kategoris' => Kategori::orderBy('nama')->get()
        ]);
    }

    // POST /buku - Simpan buku baru
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'max:10', 'unique:bukus,kode'],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);
        
        Buku::create($data);
        
        return redirect()
            ->route('buku.index')
            ->with('status', 'Buku ditambahkan.');
    }

    // GET /buku/{buku}/edit - Tampilkan form edit buku
    public function edit(Buku $buku): View
    {
        return view('buku.form', [
            'buku' => $buku,
            'kategoris' => Kategori::orderBy('nama')->get()
        ]);
    }

    // PUT /buku/{buku} - Update buku
    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $data = $request->validate([
            'kode' => [
                'required',
                'max:10',
                Rule::unique('bukus', 'kode')->ignore($buku->id)
            ],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);
        
        $buku->update($data);
        
        return redirect()
            ->route('buku.index')
            ->with('status', 'Buku diperbarui.');
    }

    // DELETE /buku/{buku} - Hapus buku
    public function destroy(Buku $buku): RedirectResponse
    {
        $buku->delete();
        
        return redirect()
            ->route('buku.index')
            ->with('status', 'Buku dihapus.');
    }
}
```

### Route Model Binding
```php
// Route: DELETE /buku/{buku}
// Laravel otomatis inject Buku model dengan ID dari URL parameter

// Tanpa model binding (manual):
public function destroy($id)
{
    $buku = Buku::findOrFail($id);
    $buku->delete();
}

// Dengan model binding (otomatis):
public function destroy(Buku $buku)
{
    $buku->delete(); // $buku sudah inject otomatis
}
```

---

## 6. ROUTES

### Resource Route
```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

// Resource route menggenerate 7 routes otomatis
// except('show') - exclude show route karena tidak dipakai
Route::resource('buku', BukuController::class)->except('show');
```

**Routes yang Dihasilkan:**
```
GET    /buku              BukuController@index   (buku.index)
GET    /buku/create       BukuController@create  (buku.create)
POST   /buku              BukuController@store   (buku.store)
GET    /buku/{buku}       BukuController@show    (buku.show) ← EXCLUDED
GET    /buku/{buku}/edit  BukuController@edit    (buku.edit)
PUT    /buku/{buku}       BukuController@update  (buku.update)
DELETE /buku/{buku}       BukuController@destroy (buku.destroy)
```

**Verifikasi Routes:**
```bash
php artisan route:list --name=buku
```

---

## 7. BLADE TEMPLATING

### CSRF Protection
```blade
<form method="POST" action="{{ route('buku.store') }}">
    @csrf  <!-- Generate CSRF token -->
    
    @method('PUT')  <!-- Untuk PUT/DELETE requests -->
    
    <!-- Input fields -->
</form>
```

### Error Handling
```blade
@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<!-- Atau untuk field spesifik -->
@error('kode')
    <span style="color: red;">{{ $message }}</span>
@enderror
```

### Session Messages
```blade
@if (session('status'))
    <p style="color: green;">{{ session('status') }}</p>
@endif
```

### Old Values (Rehydrate Form)
```blade
<input name="kode" value="{{ old('kode', $buku->kode) }}">
<!-- old() = nilai dari request sebelumnya jika validasi gagal -->
<!-- fallback = $buku->kode jika tidak ada old value -->
```

### Conditional Rendering
```blade
<h1>{{ $buku->exists ? 'Ubah Buku' : 'Tambah Buku' }}</h1>

<form action="{{ $buku->exists 
    ? route('buku.update', $buku) 
    : route('buku.store') }}">
    
    @if ($buku->exists)
        @method('PUT')
    @endif
</form>
```

### Loop & Conditionals
```blade
<table>
    @foreach ($bukus as $buku)
        <tr>
            <td>{{ $buku->kode }}</td>
            <td>{{ $buku->judul }}</td>
            <td>{{ $buku->kategori->nama }}</td>
            <td>
                <a href="{{ route('buku.edit', $buku) }}">Ubah</a>
            </td>
        </tr>
    @endforeach
</table>

@if (count($bukus) === 0)
    <p>Tidak ada buku.</p>
@endif
```

---

## 8. TESTING QUERIES

### Manual Testing di Tinker
```bash
php artisan tinker
```

```php
// Get all kategoris
Kategori::all();

// Get kategoris with bukus
Kategori::with('bukus')->get();

// Get buku with kategori
Buku::with('kategori')->get();

// Get buku spesifik
$buku = Buku::findOrFail(1);
$buku->kategori->nama;

// Create buku
Buku::create([
    'kode' => 'BK003',
    'judul' => 'Pengantar SQL',
    'kategori_id' => 2
]);

// Update buku
$buku = Buku::find(1);
$buku->update(['judul' => 'PHP Advanced']);

// Delete buku
$buku = Buku::find(1);
$buku->delete();

// Count
Buku::count();

// Order & Get
Buku::orderBy('kode')->get();
```

---

## 9. PERFORMANCE OPTIMIZATION

### N+1 Query Problem (WRONG)
```php
// WRONG: 11 queries total (1 + 10 untuk kategori)
$bukus = Buku::all(); // 1 query
foreach ($bukus as $buku) {
    echo $buku->kategori->nama; // 10 queries
}
```

### Solution: Eager Loading (CORRECT)
```php
// CORRECT: 2 queries total
$bukus = Buku::with('kategori')->get(); // 2 queries: bukus + kategoris
foreach ($bukus as $buku) {
    echo $buku->kategori->nama; // No additional queries
}
```

---

## 10. COMMON ARTISAN COMMANDS

```bash
# Migration
php artisan make:migration create_bukus_table
php artisan migrate
php artisan migrate:rollback
php artisan migrate:reset
php artisan migrate:refresh

# Model & Controller
php artisan make:model Buku
php artisan make:controller BukuController --resource
php artisan make:seeder BukuSeeder

# Database
php artisan db:seed
php artisan tinker
php artisan route:list

# Helpers
php artisan serve
php artisan cache:clear
php artisan config:clear
```

---

## 11. TROUBLESHOOTING

### Foreign Key Constraint Error
```
SQLSTATE[HY000]: General error: 1005 Can't create table
```
**Solusi:** Pastikan tabel parent (kategoris) dibuat terlebih dahulu sebelum child (bukus). Update timestamp migration.

### Model Not Found Error
```
Route [model-binding] not in collection.
```
**Solusi:** Pastikan model inject ke controller parameter: `public function edit(Buku $buku)`

### CSRF Token Mismatch
```
CSRF token mismatch.
```
**Solusi:** Include `@csrf` di form atau tambah middleware CSRF.

### Validation Error Not Showing
**Solusi:** Return `back()->withErrors()` dan display di view dengan `@foreach ($errors->all())`

---

## 12. BEST PRACTICES

1. **Always Use Eager Loading** - Gunakan `with()` untuk hindari N+1 query
2. **Validate Early** - Validasi di controller sebelum manipulasi data
3. **Use Model Binding** - Leverage route model binding untuk auto-inject
4. **Fillable Properties** - Set `protected $fillable` untuk mass assignment
5. **CSRF Protection** - Selalu include `@csrf` di form
6. **Error Messages** - Display error messages user-friendly
7. **Transactions** - Gunakan untuk operasi multi-step yang atomic
8. **Soft Delete** - Pertimbangkan `SoftDeletes` untuk safety
9. **Relationships** - Jelas define relasi di model
10. **Conventions** - Follow Laravel naming conventions

