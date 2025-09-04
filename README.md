# Sistem Informasi Manajemen Rumah Sakit

Laravel-based web application for managing hospitals and patients with a clean Bootstrap UI and server-side DataTables.

---

## ✅ Prasyarat

* **PHP** 8.2 atau lebih baru
* **Composer** 2.x
* **Database** (MySQL/MariaDB atau PostgreSQL)
* **Git**

---

## 🚀 Quick Start 

```bash
# 1) Clone repo
git clone https://github.com/fadelmohammadfadillah/laravel_fadelmohammadfadillah.git
cd laravel_fadelmohammadfadillah

# 2) Salin env & install dependencies
cp .env.example .env
composer install

# 3) Generate key & set app URL
php artisan key:generate

# 4) Atur koneksi DB di .env
DB_CONNECTION=mysql|pgsql
DB_HOST=127.0.0.1
DB_PORT=3306 # atau 5432 untuk PostgreSQL
DB_DATABASE=your_db
DB_USERNAME=your_user
DB_PASSWORD=your_pass

# 5) Migrasi & (opsional) seeder
php artisan migrate --seed

# 6) Jalankan aplikasi (dua terminal)
php artisan serve
```

## 🪪 Credential yang dapat digunakan

```
username: admin
password: admin
```

---

## 🧩 Fitur Utama

* Autentikasi admin
* CRUD **Rumah Sakit** & **Pasien**
* Tabel dengan **DataTables** (server-side processing)
* UI berbasis **Bootstrap 5** + **Bootstrap Icons**
* Modal CRUD (Bootstrap Modal)


---

## 🖼️ Screenshots


![Login](docs/screenshots/login.png)
![Manajemen Rumah Sakit](docs/screenshots/manajemen-rs.png)
![Form Rumah Sakit](docs/screenshots/modal-rs.png)
![Manajemen Pasien](docs/screenshots/manajemen-pasien.png)
![Form Pasien](docs/screenshots/modal-pasien.png)

---

## ✉️ Kontak

* Author: Fadel Mohammad Fadillah
* Email: [fadelmohammadfadillah@gmail.com](mailto:fadelmohammadfadillah.com)
* Repo: [https://github.com/fadelmohammadfadillah/laravel_fadelmohammadfadillah](https://github.com/fadelmohammadfadillah/laravel_fadelmohammadfadillah)
