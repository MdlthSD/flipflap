# FlipPlay REST API — Demo Modul 4 Pemrograman Web

Lanjutan FlipPlay dari Modul 3 (simulasi OOP berbasis CLI). Di modul ini FlipPlay dibangun ulang sebagai REST API Laravel 12 dengan database MySQL.

Ada dua entitas utama:

- **Media**: anime, manga, movie, dan series yang tersedia di FlipPlay.
- **User (Pengguna)**: pengguna yang bisa menyimpan media ke koleksi pribadinya.

Keduanya berelasi **many-to-many** (`belongsToMany`) melalui pivot table `media_user`. Pivot ini menyimpan juga kolom `status`, yang isinya salah satu dari `plan_to_watch`, `watching`, atau `completed`.

## Setup

```bash
composer install
cp .env.example .env          # sesuaikan DB_DATABASE / DB_USERNAME / DB_PASSWORD
php artisan key:generate
# buat database "flipplay" dulu di HeidiSQL / phpMyAdmin
php artisan migrate:fresh --seed
php artisan serve
```

Seeder menyiapkan 10 media (6 judul asli ditambah 4 dari Factory/Faker) dan 3 pengguna: Nafis, Budi, dan Citra. Sebagian media sudah dimasukkan ke koleksi mereka.

## Daftar Endpoint

Cek dengan `php artisan route:list --path=api`.

| Method | Endpoint | Fungsi | Status sukses |
|---|---|---|---|
| GET | `/api/media` | Daftar media (pagination). Query: `?search=`, `?type=`, `?per_page=` | 200 |
| POST | `/api/media` | Tambah media baru | 201 |
| GET | `/api/media/{id}` | Detail media beserta pengguna yang mengoleksinya | 200 |
| PATCH | `/api/media/{id}` | Ubah sebagian data media | 200 |
| DELETE | `/api/media/{id}` | Hapus media (baris pivot ikut terhapus lewat cascade) | 200 |
| GET | `/api/users` | Daftar pengguna beserta jumlah koleksi | 200 |
| GET | `/api/users/{id}` | Detail pengguna beserta koleksinya | 200 |
| GET | `/api/users/{id}/collection` | Daftar koleksi media pengguna | 200 |
| POST | `/api/users/{id}/collection` | **Custom action (attach)**: tambah media ke koleksi. Body: `{"media_id":1,"status":"watching"}` | 201 |
| DELETE | `/api/users/{id}/collection/{media_id}` | **Custom action (detach)**: hapus media dari koleksi | 200 |

### Respons error

| Status | Kapan terjadi |
|---|---|
| 422 | Validasi gagal: judul kosong, judul duplikat, `type` di luar daftar, `media_id` tidak ada, `status` tidak valid |
| 409 | Media yang sama ditambahkan dua kali ke koleksi pengguna yang sama |
| 404 | ID media/pengguna tidak ditemukan, atau media yang mau dihapus tidak ada di koleksi |

## Struktur File Penting

```
app/Models/Media.php                         relasi users() + scope search() & ofType()
app/Models/User.php                          relasi media() (koleksi)
app/Http/Controllers/MediaController.php     CRUD standar (index, show, store, update, destroy)
app/Http/Controllers/UserController.php      data pengguna + custom action attach/detach
app/Http/Requests/StoreMediaRequest.php      validasi POST (required) dan PATCH (sometimes), judul unique
app/Http/Requests/AddToCollectionRequest.php validasi body untuk attach
app/Http/Resources/MediaResource.php         format JSON + whenLoaded('users') / whenCounted / whenPivotLoaded
app/Http/Resources/UserResource.php          format JSON + whenLoaded('media')
database/migrations/*_create_media_table.php
database/migrations/*_create_media_user_table.php   pivot + foreign key + unique(media_id, user_id)
database/factories/MediaFactory.php, database/seeders/
routes/api.php
bootstrap/app.php                            respons 404 JSON yang rapi untuk /api/*
FlipPlay.postman_collection.json             21 request: happy path + failure path
```

## Pengujian dengan Postman

Import `FlipPlay.postman_collection.json` ke Postman. Variabel `base_url` default-nya `http://127.0.0.1:8000/api`. Jalankan `php artisan migrate:fresh --seed` dulu, lalu jalankan request berurutan dari folder 1 sampai 4.

1. **Media - Happy Path**: tambah, lihat, cari, filter, detail, update, hapus.
2. **Media - Failure Path**: judul kosong (422), judul duplikat (422), media tidak ada (404).
3. **Pengguna & Koleksi - Happy Path**: attach, lihat koleksi, detach.
4. **Pengguna & Koleksi - Failure Path**: media yang sama ditambahkan dua kali (409), `media_id` tidak valid (422), detach media yang tidak ada di koleksi (404).
