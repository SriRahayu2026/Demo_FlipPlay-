# FlipPlay Studio

FlipPlay adalah aplikasi katalog media berbasis web yang dikembangkan menggunakan Laravel. Aplikasi ini menyediakan fitur untuk melihat katalog media serta mengelola data media berdasarkan hak akses pengguna.

## Teknologi yang Digunakan

- Laravel
- PHP
- MySQL
- Blade Template
- JavaScript
- Vite
- JWT Authentication
- Postman

## Fitur Aplikasi

### User
- Register dan login.
- Melihat katalog media.
- Melihat informasi media.
- Logout.

### Creator
- Login dan logout.
- Mengakses Creator Studio.
- Menambahkan media.
- Melihat daftar media.
- Mengubah data media.
- Menghapus media.
- Mengunggah poster media.

## Hak Akses

| Fitur | User | Creator |
|---|---|---|
| Melihat katalog media | Ya | Ya |
| Mengakses Creator Studio | Tidak | Ya |
| Menambah media | Tidak | Ya |
| Mengubah media | Tidak | Ya |
| Menghapus media | Tidak | Ya |

## Instalasi Project

### 1. Install Dependency Backend

```bash
composer install
```

### 2. Install Dependency Frontend

```bash
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env` jika belum tersedia.

```bash
copy .env.example .env
```

Sesuaikan konfigurasi database pada file `.env`.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Generate JWT Secret

```bash
php artisan jwt:secret
```

### 6. Jalankan Migration

```bash
php artisan migrate
```

### 7. Hubungkan Storage

```bash
php artisan storage:link
```

### 8. Jalankan Frontend

```bash
npm run dev
```

### 9. Jalankan Backend

Buka terminal baru, kemudian jalankan:

```bash
php artisan serve
```

### 10. Akses Aplikasi

http://127.0.0.1:8000

## Dokumentasi API

Base URL:

```text
http://127.0.0.1:8000/api
```

### 1. Authentication

| Method | Endpoint | Autentikasi | Role | Keterangan |
|---|---|---|---|---|
| POST | /auth/register | Tidak | Publik | Registrasi akun |
| POST | /auth/login | Tidak | Publik | Login dan mendapatkan JWT |
| POST | /auth/logout | Ya | User, Creator | Logout |
| GET | /auth/me | Ya | User, Creator | Mendapatkan data akun |

### 2. Media

| Method | Endpoint | Autentikasi | Role | Keterangan |
|---|---|---|---|---|
| GET | /media | Tidak | Publik | Menampilkan daftar media |
| GET | /media/{medium} | Tidak | Publik | Menampilkan detail media |
| POST | /media | Ya | Creator | Menambahkan media |
| PUT/PATCH | /media/{medium} | Ya | Creator | Mengubah media |
| DELETE | /media/{medium} | Ya | Creator | Menghapus media |

### 3. Koleksi Media Pengguna

| Method | Endpoint | Autentikasi | Keterangan |
|---|---|---|---|
| GET | /users/{user}/media | Ya | Menampilkan koleksi pengguna |
| POST | /users/{user}/media | Ya | Menambahkan koleksi pengguna |
| DELETE | /users/{user}/media/{media} | Ya | Menghapus koleksi pengguna |

### 4. JWT Authentication

API menggunakan JWT (JSON Web Token).

Setelah login berhasil, token dikirim melalui header:

```text
Authorization: Bearer {token}
```

### 5. HTTP Status Code

| Status | Keterangan |
|---|---|
| 200 OK | Request berhasil |
| 201 Created | Data berhasil dibuat |
| 401 Unauthorized | Autentikasi tidak valid |
| 403 Forbidden | Pengguna tidak memiliki izin |
| 422 Unprocessable Content | Validasi data gagal |

### 6. Upload Poster

Upload poster media menggunakan FormData dengan format
multipart/form-data.

Poster dapat ditampilkan melalui URL file yang dikembalikan API.
