Cara Menjalankan Proyek Laravel Ini

1. Salin File .env

Salin file .env.example ke .env dan sesuaikan variabelnya sesuai kebutuhan.

2. Install Dependensi PHP

Jalankan perintah berikut untuk menginstall dependensi PHP dengan Composer:

composer install

3. Install Dependensi Frontend

Gunakan npm untuk menginstall dependensi frontend:

npm install

4. Instalasi Tambahan

Untuk menggunakan fitur tambahan dalam proyek ini, jalankan perintah berikut:

Install Simple QR Code untuk pembuatan kode QR:

composer require simplesoftwareio/simple-qrcode

Install Puppeteer untuk rendering halaman berbasis JavaScript:

npm install puppeteer

Install Vinkla Hashids untuk enkripsi ID dalam URL:

composer require vinkla/hashids:^11.0

Install Spatie Browsershot untuk menangkap tampilan halaman sebagai gambar atau PDF:

composer require spatie/browsershot

==========NOTE===========

if current php version < 8.2.0, try to ignore the platform requirements:

composer require spatie/browsershot --ignore-platform-reqs

(Pastikan command ini dijalankan paling terakhir agar tidak mengganggu pemasangan requirement lainnya)

=======END NOTE==========

Perbarui Autoload agar Laravel mengenali helper:

composer dump-autoload

5. Buat Storage Link

Pastikan storage bisa diakses dengan menjalankan perintah:

php artisan storage:link

6. Migrasi Database

Jalankan perintah berikut untuk membuat tabel di database:

php artisan migrate

7. Jalankan Seeder (Opsional)

Jika ingin mengisi database dengan data awal, jalankan seeder berikut:

php artisan db:seed

Gunakan kredensial berikut untuk login:

Username: superadmin@gmail.com, admin@gmail.com, manager@gmail.com, atau employee@gmail.com

Password: 12345

8. Jalankan Server Laravel

Jalankan server Laravel dengan perintah berikut:

php artisan serve

9. Jalankan Vite untuk Frontend

Untuk menjalankan build frontend, gunakan perintah:

npm run dev