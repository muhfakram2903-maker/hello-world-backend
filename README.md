# Hello World Native PHP API

Project back-end REST API sederhana yang dibangun menggunakan **PHP Native (tanpa framework, tanpa database)**. 
API ini dirancang dengan struktur *Route → Controller → Helper* yang bersih, modular, dan mengembalikan respons JSON yang konsisten.

## Fitur Utama

- PHP Native 8+
- Tanpa Framework (Laravel, CI, dll.)
- Tanpa Database (MySQL, PostgreSQL, dll.)
- Tanpa Library Pihak Ketiga
- *JSON Response Helper* untuk respons konsisten (Success/Error format)
- *Routing* Sederhana
- *Global Error Handling* (Menangkap Exception & Error menjadi JSON)
- *Request Validation* Dasar (Hanya menerima method GET)

## Struktur Project

```text
hello-world-backend/
├── controllers/
│   └── HelloController.php     # Logika endpoint API
├── helpers/
│   └── Response.php            # Helper untuk standarisasi JSON Output
├── routes/
│   └── api.php                 # Routing sederhana
├── index.php                   # Entry point aplikasi & Error handler
├── .htaccess                   # Konfigurasi rewrite URL untuk Apache
└── README.md                   # Dokumentasi
```

## Cara Menjalankan Project

Project ini dapat dijalankan dengan dua cara yang mudah.

### Opsi 1: PHP Built-in Server (Rekomendasi / Paling Mudah)
Jika PHP sudah terinstall di path sistem Anda:
1. Buka Terminal / Command Prompt.
2. Navigasi ke direktori project ini (`cd c:\xampp\htdocs\hello-world-backend\hello-world-backend`).
3. Jalankan perintah:
   ```bash
   php -S localhost:8000
   ```
4. Buka URL: `http://localhost:8000/`

### Opsi 2: Menggunakan XAMPP (Apache)
1. Pastikan folder project berada di dalam `c:\xampp\htdocs\hello-world-backend\hello-world-backend`.
2. Nyalakan layanan **Apache** melalui XAMPP Control Panel.
3. API dapat diakses melalui browser atau Postman di URL:
   `http://localhost/hello-world-backend/hello-world-backend/`
   *(Catatan: File `.htaccess` sudah disertakan untuk meng-handle virtual routing Apache).*

## Dokumentasi API (Endpoints)

Semua *endpoint* wajib menggunakan metode **GET** dan akan mengembalikan data dalam format **JSON**.

### 1. Root / API Info
- **URL**: `/`
- **Method**: `GET`
- **Deskripsi**: Menampilkan informasi umum mengenai API.

### 2. Hello World
- **URL**: `/api/hello`
- **Method**: `GET`
- **Deskripsi**: Mengembalikan pesan *Hello World!*.

### 3. App Info
- **URL**: `/api/info`
- **Method**: `GET`
- **Deskripsi**: Menampilkan informasi aplikasi dan spesifikasi server/PHP.

### 4. Features List
- **URL**: `/api/features`
- **Method**: `GET`
- **Deskripsi**: Menampilkan daftar fitur yang telah diimplementasikan dalam bentuk *array JSON*.

## Format Respons JSON

Seluruh respons dari API ini menggunakan format standarisasi seperti berikut:

### Contoh Sukses (HTTP 200 OK):
```json
{
  "status": "success",
  "data": {
    "message": "Hello World!"
  }
}
```

### Contoh Error (HTTP 400/404/405/500):
```json
{
  "status": "error",
  "message": "Endpoint not found."
}
```
