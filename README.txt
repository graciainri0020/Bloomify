BLOOMIFY — PHP Native + MySQL (XAMPP)
======================================

Kebutuhan:
- XAMPP (Apache + MySQL/MariaDB)
- PHP 8.x (PHP 7.4+ biasanya dapat berjalan)
- Browser dan VS Code

INSTALASI:
1. Extract folder Bloomify ke C:\xampp\htdocs\Bloomify
2. Buka XAMPP Control Panel, Start Apache dan MySQL.
3. Buka http://localhost/phpmyadmin
4. Import database.sql (tab Import). Database bloomify dan tabel akan dibuat.
5. Buka http://localhost/Bloomify/install.php satu kali untuk membuat akun demo dengan password yang di-hash.
6. Buka http://localhost/Bloomify/
7. Hapus install.php setelah setup selesai.

Akun demo:
Admin: admin@bloomify.local | Bloomify123!
Customer: customer@bloomify.local | Customer123!

FITUR:
- Homepage, katalog/filter/sort, detail produk, wishlist, cart, custom bouquet
- Login/register menggunakan password_hash/password_verify
- Checkout simpan order dan order items di MySQL (payment simulation)
- Order history, cancel pending, tracking
- Admin dashboard, product CRUD, status order, customer list
- Contact form menyimpan pesan
- Responsive Bootstrap 5 + custom CSS

CATATAN:
- Prototype untuk tugas mahasiswa. Pembayaran QRIS/transfer/COD hanya simulasi.
- Aset visual produk dibuat sebagai SVG lokal yang ringan. Nama file di database berformat .jpg, helper akan mencari pasangan .jpg.svg yang disediakan.
- Newsletter hanya menerima input pada tampilan saat ini (belum diintegrasikan ke layanan email).
- Custom bouquet dihitung berdasarkan pilihan dan dimasukkan ke session cart. Detail custom tersimpan di session; penyimpanan detail custom ke order item dapat dikembangkan.
- Untuk keamanan deployment publik, tambahkan konfigurasi environment, HTTPS, pembatasan upload, dan hapus install.php.
