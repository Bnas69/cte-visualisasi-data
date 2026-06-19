# Implementasi CTE untuk Visualisasi Data Penjualan Berbasis Web

Aplikasi web sederhana untuk tugas besar mata kuliah **Grafik dan Visualisasi Data**. Project ini menunjukkan bagaimana **Common Table Expression (CTE)** digunakan untuk mengolah data penjualan dari MySQL sebelum ditampilkan dalam bentuk KPI, tabel, dan grafik Chart.js.

## Identitas Project

Judul:
**Implementasi Common Table Expression (CTE) untuk Visualisasi Data Penjualan Berbasis Web**

Mata Kuliah:
**Grafik dan Visualisasi Data**

Dosen Pengampu:
**Irfan Nurdiansyah, S.Kom., M.Kom.**

Anggota Kelompok:

1. Mohammad Ardiansyah Rizki Dermawan - 411232037
2. Andi Pratama Kurniawan - 411232015

## Tech Stack

- Laravel 13
- PHP 8.4
- Node.js
- Vite
- MySQL
- Blade Template
- Bootstrap 5
- Chart.js
- Laravel Auth berbasis session
- Migration dan Seeder Laravel

## Fitur Aplikasi

- Login sederhana menggunakan session
- Dashboard visualisasi data penjualan
- KPI total transaksi, total pendapatan, total produk terjual, dan rata-rata transaksi
- Grafik tren penjualan bulanan
- Grafik penjualan berdasarkan kategori
- Grafik distribusi metode pembayaran
- Grafik top produk terlaris
- Tabel ringkasan kategori
- Halaman data penjualan dengan filter tanggal dan kategori
- Halaman tentang project
- API JSON `/api/dashboard-summary`
- Query CTE asli menggunakan SQL `WITH`

## Akun Login Default

```text
Email: admin@cte.test
Password: password
```

## Struktur Database

Tabel utama:

- `users`: data user login
- `categories`: kategori produk
- `products`: produk, harga, dan stok
- `sales`: transaksi penjualan
- `sale_details`: detail produk dalam transaksi

Relasi:

- Satu `category` memiliki banyak `product`
- Satu `product` dimiliki oleh satu `category`
- Satu `sale` memiliki banyak `sale_detail`
- Satu `sale_detail` dimiliki oleh satu `sale`
- Satu `sale_detail` dimiliki oleh satu `product`

## Penjelasan CTE

Common Table Expression atau CTE adalah query sementara yang dibuat dengan keyword `WITH`. CTE membuat query analisis lebih mudah dibaca karena proses pengolahan data bisa dibagi menjadi beberapa tahap.

Pada project ini, CTE digunakan untuk:

- Menghitung KPI summary
- Menghitung tren penjualan bulanan
- Menghitung penjualan per kategori
- Menghitung top produk terlaris
- Menghitung distribusi metode pembayaran

Contoh query CTE:

```sql
WITH sales_summary AS (
    SELECT
        s.id AS sale_id,
        SUM(sd.subtotal) AS transaction_total,
        SUM(sd.quantity) AS total_items
    FROM sales s
    JOIN sale_details sd ON sd.sale_id = s.id
    GROUP BY s.id
)
SELECT
    COUNT(sale_id) AS total_transactions,
    SUM(transaction_total) AS total_revenue,
    SUM(total_items) AS total_items_sold,
    AVG(transaction_total) AS average_transaction
FROM sales_summary;
```

File query CTE:

```text
app/Services/DashboardCteService.php
```

## Route Aplikasi

```text
GET  /login
POST /login
POST /logout
GET  /
GET  /dashboard
GET  /sales
GET  /about
GET  /api/dashboard-summary
```

Halaman `/dashboard`, `/sales`, dan `/about` hanya bisa dibuka setelah login.

## Endpoint API

```text
GET /api/dashboard-summary
```

Contoh response:

```json
{
  "summary": {
    "total_transactions": 0,
    "total_revenue": 0,
    "total_items_sold": 0,
    "average_transaction": 0
  },
  "monthly_trend": [],
  "category_sales": [],
  "top_products": [],
  "payment_methods": []
}
```

## Instalasi

Jalankan dari folder project:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
```

Akses aplikasi:

```text
http://127.0.0.1:8000
```

## Setting `.env`

Contoh konfigurasi MySQL:

```env
APP_NAME="CTE Visualisasi Data"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cte_visualisasi_data
DB_USERNAME=root
DB_PASSWORD=
```

Buat database jika belum ada:

```sql
CREATE DATABASE cte_visualisasi_data CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Jika database sudah pernah dimigrasikan dengan struktur lama saat pengembangan, jalankan:

```bash
php artisan migrate:fresh --seed
```

## Cara Menjalankan Project

Terminal pertama:

```bash
npm run dev
```

Terminal kedua:

```bash
php artisan serve
```

Lalu buka:

```text
http://127.0.0.1:8000
```

## Catatan Presentasi

Alur aplikasi:

1. Seeder membuat user admin, kategori, produk, transaksi, dan detail transaksi.
2. User login melalui halaman `/login`.
3. Dashboard mengambil data dari service CTE.
4. CTE mengolah data transaksi menjadi ringkasan analitik.
5. Blade dan Chart.js menampilkan hasil CTE menjadi dashboard.
6. Halaman `/sales` menampilkan data mentah penjualan sebagai pembanding.

Project ini sengaja dibuat sederhana agar mudah dipahami, mudah dijalankan, dan cocok untuk presentasi tugas besar.
