# PANDUAN DEPLOYMENT LENGKAP KOSKU KE PRODUCTION HOSTING

Panduan ini disusun untuk memandu Anda memindahkan aplikasi **KosKu** dari lingkungan pengembangan (*local development*) ke server hosting production (**cPanel / DirectAdmin / CyberPanel / VPS Nginx / Apache**) hingga online 100% dan siap digunakan komersial.

---

## 1. PERSYARATAN SERVER (MINIMUM REQUIREMENTS)

- **PHP**: 8.2, 8.3, atau 8.4
- **Database**: MySQL 5.7+ / MySQL 8.0+ / MariaDB 10.3+
- **Web Server**: Nginx atau Apache (dengan modul `mod_rewrite` aktif)
- **Ekstensi PHP Wajib**:
  - `pdo_mysql`
  - `openssl`
  - `mbstring`
  - `tokenizer`
  - `xml` / `dom` / `xmlwriter`
  - `curl`
  - `fileinfo`
  - `gd`
  - `bcmath`
  - `zip`
- **Sertifikat SSL**: Let's Encrypt / AutoSSL (HTTPS Wajib untuk OAuth Google & Apple)

---

## 2. PILIHAN A: DEPLOYMENT PADA CPANEL / SHARED HOSTING

### Langkah 1: Persiapan File & Upload
1. Buat arsip ZIP dari seluruh folder project `kosku-laravel`.
   > **Perhatian**: Pastikan folder `.git`, `node_modules`, dan file `.env` lokal **tidak diikutsertakan** atau dihapus dari ZIP sebelum diunggah.
2. Masuk ke **cPanel File Manager**.
3. Di luar folder `public_html` (misal di root home: `/home/username/kosku`), buat folder baru bernama `kosku`.
4. Unggah file ZIP project ke folder `/home/username/kosku` dan ekstrak.

### Langkah 2: Mengatur Dokumen Publik (public_html)
Ada dua metode standar di cPanel:

#### Metode Rekomendasi (Subdomain atau Ubah Document Root):
Jika hosting mendukung mengubah Document Root di menu *Domains*, arahkan Document Root domain ke:
`/home/username/kosku/public`

#### Metode Alternatif (Pindahkan isi folder public):
1. Pindahkan seluruh isi folder `/home/username/kosku/public/*` (termasuk `.htaccess` dan `index.php`) ke dalam folder `public_html`.
2. Buka file `public_html/index.php`, lalu sesuaikan path autoload dan bootstrap:
   ```php
   // Ganti baris:
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';

   // Menjadi:
   require __DIR__.'/../kosku/vendor/autoload.php';
   $app = require_once __DIR__.'/../kosku/bootstrap/app.php';
   ```

### Langkah 3: Konfigurasi Database MySQL
1. Di cPanel, buka **MySQL Databases**.
2. Buat database baru, contoh: `u12345_kosku_db`.
3. Buat user database baru dan password yang kuat, contoh: `u12345_kosku_user`.
4. Hubungkan user ke database dan centang **ALL PRIVILEGES**.
5. Simpan nama database, username, dan password tersebut.

### Langkah 4: Membuat & Mengisi File .env
1. Buka folder project `/home/username/kosku/`.
2. Salin `.env.example` menjadi `.env`.
3. Edit file `.env` dan sesuaikan nilainya:
   ```env
   APP_NAME="KosKu Residence"
   APP_ENV=production
   APP_KEY=base64:GENERATE_KEY_ANDA
   APP_DEBUG=false
   APP_URL=https://namadomainanda.com

   LOG_CHANNEL=stack
   LOG_LEVEL=error

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=u12345_kosku_db
   DB_USERNAME=u12345_kosku_user
   DB_PASSWORD=PasswordDatabaseKuatAnda!

   SESSION_DRIVER=database
   SESSION_LIFETIME=120
   SESSION_ENCRYPT=false
   SESSION_PATH=/
   SESSION_DOMAIN=null

   # Kredensial Google OAuth (Opsional - Lihat OAUTH_SETUP_GUIDE.md)
   GOOGLE_CLIENT_ID=
   GOOGLE_CLIENT_SECRET=
   GOOGLE_REDIRECT_URI=https://namadomainanda.com/penyewa/auth/google/callback

   # Kredensial Sign in with Apple (Opsional - Lihat OAUTH_SETUP_GUIDE.md)
   APPLE_CLIENT_ID=
   APPLE_CLIENT_SECRET=
   APPLE_REDIRECT_URI=https://namadomainanda.com/penyewa/auth/apple/callback
   ```

### Langkah 5: Jalankan Migration & Storage Link
Jika Anda memiliki akses **cPanel Terminal** atau SSH:
```bash
cd /home/username/kosku
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Jika **tidak ada akses SSH**:
1. Buat route sementara atau jalankan migration melalui phpMyAdmin dengan mengekspor schema lokal ke file `.sql` dan melakukan *Import* di phpMyAdmin cPanel.
2. Untuk storage link, buat symlink melalui Cron Job satu kali:
   ```bash
   ln -s /home/username/kosku/storage/app/public /home/username/public_html/storage
   ```

---

## 3. PILIHAN B: DEPLOYMENT PADA VPS (UBUNTU 22.04 / 24.04 DENGAN NGINX)

### Langkah 1: Update & Install Dependensi
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server git unzip curl
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.3-fpm php8.3-mysql php8.3-curl php8.3-gd php8.3-mbstring \
php8.3-xml php8.3-zip php8.3-bcmath php8.3-intl
```

### Langkah 2: Install Composer
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### Langkah 3: Clone / Upload Repository
```bash
sudo mkdir -p /var/www/kosku
sudo chown -R $USER:$USER /var/www/kosku
cd /var/www/kosku

# Taruh source code di direktori ini
git clone <URL_REPO_ANDA> .

# Install dependensi PHP untuk production
composer install --no-dev --optimize-autoloader
```

### Langkah 4: Konfigurasi Permissions Folder
```bash
sudo chown -R www-data:www-data /var/www/kosku/storage /var/www/kosku/bootstrap/cache
sudo chmod -R 775 /var/www/kosku/storage /var/www/kosku/bootstrap/cache
```

### Langkah 5: Konfigurasi Database & Migrasi
```bash
sudo mysql -u root
```
Di dalam MySQL console:
```sql
CREATE DATABASE kosku_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'kosku_user'@'localhost' IDENTIFIED BY 'PasswordSuperKuat123!';
GRANT ALL PRIVILEGES ON kosku_db.* TO 'kosku_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Jalankan perintah Laravel:
```bash
cp .env.example .env
nano .env # Sesuaikan konfigurasi database dan APP_URL
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Langkah 6: Konfigurasi Virtual Host Nginx
Buat file konfigurasi `/etc/nginx/sites-available/kosku`:
```nginx
server {
    listen 80;
    server_name kosku.domainanda.com;
    root /var/www/kosku/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan konfigurasi dan restart Nginx:
```bash
sudo ln -s /etc/nginx/sites-available/kosku /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Langkah 7: Pasang SSL Gratis (Certbot Let's Encrypt)
```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d kosku.domainanda.com
```

---

## 4. CHECKLIST KEAMANAN PRODUCTION (SECURITY HARDENING)

1. [x] **`APP_DEBUG=false`**: Wajib diset `false` agar stack trace error database tidak bocor ke publik.
2. [x] **`APP_ENV=production`**: Menjamin optimasi caching dan proteksi error handler Laravel.
3. [x] **Proteksi File Sensitif**: Pastikan file `.env`, folder `.git`, dan file konfigurasi tidak dapat diakses langsung via URL browser (Nginx & Apache `.htaccess` sudah memiliki aturan `deny all` untuk folder/file dengan awalan titik).
4. [x] **Rate Limiting Aktif**: Route login admin dan login/registrasi penyewa dilindungi middleware `throttle:5,1` untuk mencegah serangan Brute Force.
5. [x] **Upload Sanitasi**: File bukti DP dan foto kamar dibatasi tipe `image/*` dengan ukuran maksimal 3MB.
6. [x] **HTTPS Diwajibkan**: OAuth Google & Apple serta pengiriman session cookie aman mewajibkan koneksi terenkripsi SSL.

---

## 5. AKUN DEFAULT SETELAH SEEDING

Setelah menjalankan `php artisan db:seed`, akun default yang dapat digunakan adalah:

- **Pengelola (Admin)**:
  - URL Login: `https://domainanda.com/login`
  - Username: `admin`
  - Password: `admin123`
  - *Sangat disarankan langsung mengganti password di menu Pengaturan setelah login pertama.*

- **Penyewa Uji Coba**:
  - URL Login: `https://domainanda.com/penyewa/login`
  - Email: `badrun@gmail.com`
  - Password: `password123`
