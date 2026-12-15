

## Autentikasi & Header

API menggunakan **Laravel Sanctum** (Bearer Token).

- **Header umum:**
  ```
  Accept: application/json
  ```
- **Header untuk endpoint Private / Admin:**
  ```
  Authorization: Bearer <token>
  Accept: application/json
  ```

---

## Daftar Endpoint

### 1. Auth (Public & Private)

| Method | Endpoint | Akses | Keterangan |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/auth/register` | Public | Registrasi user baru |
| `POST` | `/api/v1/auth/login` | Public | Login & mendapatkan Bearer token |
| `POST` | `/api/v1/auth/logout` | Private (`auth:sanctum`) | Logout & hapus token aktif |
| `GET` | `/api/v1/auth/me` | Private (`auth:sanctum`) | Ambil data profil user yang sedang login |

---

### 2. Katalog Publik (Tanpa Login)

| Method | Endpoint | Akses | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/categories` | Public | Daftar semua kategori |
| `GET` | `/api/v1/categories/{slug}` | Public | Detail kategori berdasarkan slug |
| `GET` | `/api/v1/products` | Public | Daftar produk (mendukung filter & pencarian) |
| `GET` | `/api/v1/products/{slug}` | Public | Detail produk berdasarkan slug |
| `GET` | `/api/v1/products/{slug}/availability` | Public | Cek ketersediaan stok produk |

**Query Parameter untuk `GET /api/v1/products`:**
- `search` — cari nama produk (contoh: `?search=tenda`)
- `category_id` — filter berdasarkan ID kategori
- `status` — `available` atau `unavailable`
- `min_price` / `max_price` — rentang harga per hari
- `sort` — `price_asc`, `price_desc`, `name_asc`, `newest`
- `per_page` — jumlah item per halaman (default `12`, maks `50`)

> **Catatan Foto Produk:** Response produk menyertakan field `image_url` (berisi URL publik ke `storage/products/...`, atau `null` jika belum ada foto).

---

### 3. Rental Customer (Private — `auth:sanctum`)

| Method | Endpoint | Akses | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/rentals` | Private | Daftar riwayat rental milik user yang login |
| `POST` | `/api/v1/rentals` | Private | Buat pengajuan rental baru |
| `GET` | `/api/v1/rentals/{id}` | Private | Detail rental milik user yang login |

---

### 4. Admin (`auth:sanctum` + `admin`)

Hanya dapat diakses oleh user dengan `role = 'admin'`.

#### Manajemen Rental
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| `GET` | `/api/v1/admin/rentals` | Daftar semua rental |
| `GET` | `/api/v1/admin/rentals/{id}` | Detail rental |
| `PUT` | `/api/v1/admin/rentals/{id}/status` | Update status rental |

#### Manajemen Kategori
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| `POST` | `/api/v1/admin/categories` | Tambah kategori baru |
| `PUT` / `PATCH` | `/api/v1/admin/categories/{id}` | Update kategori |
| `DELETE` | `/api/v1/admin/categories/{id}` | Hapus kategori |

#### Manajemen Produk & Upload Foto
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| `POST` | `/api/v1/admin/products` | Tambah produk *(belum diimplementasikan / 501)* |
| `PUT` / `PATCH` | `/api/v1/admin/products/{id}` | Update produk *(belum diimplementasikan / 501)* |
| `DELETE` | `/api/v1/admin/products/{id}` | Hapus produk *(belum diimplementasikan / 501)* |
| `POST` | `/api/v1/admin/products/{id}/image` | Upload atau ganti foto produk |

**Cara Upload Foto Produk (`POST /api/v1/admin/products/{id}/image`):**
- Gunakan body **`form-data`**
- Key: `image` (tipe **File**)
- Format yang didukung: `jpeg`, `png`, `jpg`, `webp` (maksimal `2MB`)
- File akan disimpan di `storage/app/public/products/`, dan path-nya otomatis tersimpan di kolom `products.image`.
