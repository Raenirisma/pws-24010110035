<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Praktikum Web Service Laravel

## Identitas Mahasiswa

- **Nama:** Raeni Rismayanti
- **NIM:** 24010110035
- **Mata Kuliah:** Praktikum Web Service

## Perhitungan Nomor Provinsi

Dua digit terakhir NIM adalah **35**.

Rumus perhitungan:

(35 mod 38) + 1 = 36

Berdasarkan hasil perhitungan tersebut, provinsi yang diperoleh adalah **Papua Tengah** dengan kode provinsi **PPT**.

## Daftar Endpoint API

### A. API Kota (Cities)

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/cities` | Menampilkan seluruh kota/kabupaten |
| GET | `/api/provinces/{province}/cities` | Menampilkan kota berdasarkan provinsi |
| GET | `/api/cities/{city}` | Menampilkan detail kota |
| POST | `/api/cities` | Menambahkan kota |
| PUT/PATCH | `/api/cities/{city}` | Memperbarui data kota |
| DELETE | `/api/cities/{city}` | Menghapus kota |

### B. API Kecamatan (Districts)

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/districts` | Menampilkan seluruh kecamatan |
| GET | `/api/cities/{city}/districts` | Menampilkan kecamatan berdasarkan kota |
| GET | `/api/districts/{district}` | Menampilkan detail kecamatan |
| POST | `/api/districts` | Menambahkan kecamatan |
| PUT/PATCH | `/api/districts/{district}` | Memperbarui data kecamatan |
| DELETE | `/api/districts/{district}` | Menghapus kecamatan |

## Cara Menjalankan Project

1. Clone repository.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Buat database baru.
5. Sesuaikan konfigurasi database pada file `.env`.
6. Jalankan `php artisan key:generate`.
7. Jalankan `php artisan migrate --seed`.
8. Jalankan `php artisan serve`.

Project dapat diakses melalui `http://127.0.0.1:8000`.