# Project Management Tool

## Deskripsi
Aplikasi **Web Project Management Tool** sederhana untuk mengelola tugas proyek (Task Management). Aplikasi ini dibuat sebagai prototype untuk kebutuhan seleksi magang, dengan fokus pada alur kerja, integrasi automation, dan kerapian struktur kode.

Fitur utama:
- CRUD Task (Tambah, Lihat, Update, Hapus)
- Dashboard sederhana berbasis PHP
- Integrasi **n8n** menggunakan Webhook (notifikasi saat task dibuat)
- Chatbot sederhana untuk menanyakan status task

---

## Teknologi yang Digunakan
- PHP (Native)
- MySQL / MariaDB
- HTML & CSS
- n8n (Automation via Webhook)

---

## Struktur Folder
```
project-management/
├── vendor/
├── .env
├── .env.example
├── .gitignore
├── add_task.php
├── chat_bot.php
├── chatbot-handler.php
├── composer.json
├── composer.lock
├── config.php
├── db.php
├── delete_task.php
├── detail_task.php
├── index.php
├── n8n_webhook.php
├── style.css
├── task.php
├── update_task.php
└── database.sql
```

---

## Setup Database
1. Buka **phpMyAdmin**
2. Buat database baru, contoh:
   ```
   project_management
   ```
3. Import file database:
   - Gunakan file `database.sql` yang ada di root folder project-management
4. Pastikan konfigurasi database sesuai di file `db.php`

Contoh konfigurasi `db.php`:
```php
$conn = mysqli_connect("localhost", "root", "", "project_management");
```

---

## Cara Menjalankan Aplikasi
1. Pastikan **XAMPP / Laragon** sudah berjalan (Apache & MySQL)
2. Letakkan folder `project-management` ke dalam:
   ```
   htdocs/
   ```
3. Akses aplikasi melalui browser:
   ```
   http://localhost/project-management/index.php
   ```

---

## Integrasi n8n
- File `n8n_webhook.php` digunakan untuk mengirim data task ke workflow n8n
- Workflow n8n akan mengirim notifikasi (Email / Telegram / Slack) setiap task baru dibuat

---

## Catatan
- Aplikasi ini dibuat sebagai prototype sederhana
- Fokus utama pada alur kerja, integrasi, dan fungsionalitas dasar

