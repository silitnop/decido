# Decido

**Kamu yang memilih, Decido yang membantu memutuskan.**

Decido adalah website berbasis Laravel yang membantu pengguna menentukan makanan ketika sedang bingung ingin makan apa. Berbeda dari aplikasi rekomendasi biasa yang menawarkan katalog milik platform, Decido tidak memberi pilihan baru. Decido membantu pengguna memilih dari makanan yang **sudah mereka kenal**.

## Cara Kerja

1. Pengguna memasukkan sendiri makanan yang biasa dimakan atau ingin dicoba, lengkap dengan harga, kategori, tingkat kepedasan, lokasi, dan estimasi waktu.
2. Saat bingung, pengguna mengisi kondisi saat itu: **budget, preferensi pedas, waktu yang tersedia, dan mood** (lapar, biasa, ngemil).
3. Sistem **menyaring** makanan yang tidak memenuhi batas (harga melebihi budget, waktu terlalu lama, rasa pedas tidak sesuai).
4. Makanan yang tersisa dihitung **Match Score**-nya, lalu ditampilkan sebagai rekomendasi teratas beserta alasan kenapa cocok dan kenapa makanan lain tersingkir.
5. Jika masih ragu, fitur **Decide For Me** memilihkan secara acak dari 3 rekomendasi teratas.
6. Setelah mencoba, pengguna memberi rating dan feedback. Data ini ikut menentukan skor di rekomendasi berikutnya.

## Fitur Utama

- Login dan registrasi (Laravel Breeze)
- Pengelolaan pilihan makanan (CRUD) beserta upload gambar
- Decision engine: filter dan Match Score
- Penjelasan rekomendasi: alasan cocok dan alasan tersingkir
- Decide For Me (pilihan acak dari rekomendasi terbaik)
- Rating dan feedback
- Favorit
- Riwayat keputusan
- Personal preference: rating sebelumnya memengaruhi skor berikutnya

## Match Score

Skor maksimal 100, dihitung dari makanan yang lolos filter.

| Komponen | Bobot maksimal |
|---|---|
| Kecocokan harga terhadap budget | 30 |
| Kecocokan waktu | 20 |
| Kecocokan mood dengan jenis hidangan | 20 |
| Rating dari riwayat pengguna | 20 |
| Preferensi pedas | 5 |
| Bonus favorit | 5 |

Logika ini ada di `app/Services/MatchScoreService.php`.

## Teknologi

- PHP 8.2+ dan Laravel 12
- MySQL
- Blade, CSS (tanpa framework), JavaScript sederhana
- Laravel Breeze untuk autentikasi
- Desain UI dibuat di Figma

## Arsitektur

MVC Laravel dengan tambahan Service Layer.

```
Route + Middleware (auth)
        |
   Controller  --->  Service (MatchScoreService)
        |                    |
        |                  Model (Eloquent) ---> Database (MySQL)
        v
   View (Blade + layout + partials)
```

| Lapisan | Isi |
|---|---|
| View | `resources/views` (layout `app` dan `auth`, partials sidebar, topbar, dll) |
| Controller | `Food`, `Decision`, `Rating`, `Favorite`, `History`, `Dashboard` |
| Service | `MatchScoreService` |
| Model | `User`, `Food`, `Decision`, `Rating` |

## Struktur Database

| Tabel | Fungsi |
|---|---|
| `users` | Akun pengguna |
| `foods` | Makanan yang diinput pengguna |
| `decisions` | Riwayat setiap sesi keputusan (kondisi dan hasil) |
| `ratings` | Rating dan feedback setelah mencoba |
| `favorites` | Makanan favorit pengguna |

Relasi utama: `users` memiliki banyak `foods`, `decisions`, `ratings`, dan `favorites`. `foods` memiliki banyak `ratings`.

## Cara Menjalankan

Prasyarat: PHP 8.2+, Composer, Node.js 18+, dan MySQL (misalnya XAMPP).

```bash
git clone https://github.com/USERNAME/NAMA-REPO.git
cd NAMA-REPO

composer install
cp .env.example .env
php artisan key:generate
```

Buat database `decido` di phpMyAdmin, lalu sesuaikan `DB_*` di file `.env`. Setelah itu:

```bash
php artisan migrate
php artisan storage:link
npm install
npm run dev
```

Di terminal kedua:

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`, lalu daftar akun baru.

## Daftar Halaman

| Halaman | URL |
|---|---|
| Login | `/login` |
| Beranda | `/dashboard` |
| Pilihanku | `/foods` |
| Tambah makanan | `/foods/create` |
| Makan apa hari ini | `/decide` |
| Riwayat | `/history` |
| Favorit | `/favorites` |

## Desain

Desain UI: [link Figma](https://www.figma.com/)

## Screenshot


## Anggota Kelompok



## Lisensi

Proyek ini dibuat untuk keperluan tugas perkuliahan.