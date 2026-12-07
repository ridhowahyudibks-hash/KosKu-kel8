# DOKUMENTASI LENGKAP ENVIRONMENT VARIABLES (.ENV) KOSKU

File `.env` digunakan untuk mengatur konfigurasi lingkungan aplikasi **KosKu** tanpa mengubah kode program. Pastikan file `.env` tidak pernah di-commit ke Git public repository.

Berikut adalah daftar seluruh variabel yang didukung beserta penjelasan fungsinya:

---

## 1. APLIKASI DASAR (CORE LARAVEL)

| Variabel | Tipe / Nilai Default | Penjelasan |
| :--- | :--- | :--- |
| `APP_NAME` | `"KosKu Residence"` | Nama brand aplikasi yang ditampilkan pada judul halaman, email, dan kwitansi. |
| `APP_ENV` | `production` / `local` | Gunakan `production` di server hosting agar mode keamanan maksimal aktif. |
| `APP_KEY` | `base64:...` | Kunci enkripsi 32-karakter. Generate dengan perintah `php artisan key:generate`. |
| `APP_DEBUG` | `false` | **Wajib `false` di hosting production** untuk mencegah kebocoran data sensitif. |
| `APP_TIMEZONE` | `Asia/Jakarta` | Zona waktu aplikasi (WIB). Mengatur waktu pencatatan transaksi dan log. |
| `APP_URL` | `https://domainanda.com` | URL publik domain tempat website KosKu diakses. Wajib diawali HTTPS di hosting. |
| `APP_LOCALE` | `id` | Bahasa aplikasi (Bahasa Indonesia). |

---

## 2. DATABASE (MYSQL / MARIADB)

| Variabel | Contoh Nilai | Penjelasan |
| :--- | :--- | :--- |
| `DB_CONNECTION` | `mysql` | Driver database (gunakan `mysql` di hosting production). |
| `DB_HOST` | `127.0.0.1` / `localhost` | Host database (umumnya `127.0.0.1` atau `localhost` di cPanel). |
| `DB_PORT` | `3306` | Port default MySQL. |
| `DB_DATABASE` | `u12345_kosku_db` | Nama database MySQL yang dibuat di hosting. |
| `DB_USERNAME` | `u12345_kosku_user` | Username database MySQL. |
| `DB_PASSWORD` | `PasswordRahasiaAnda` | Password user database MySQL. |

---

## 3. SESSION, CACHE & QUEUE

| Variabel | Nilai Rekomendasi | Penjelasan |
| :--- | :--- | :--- |
| `SESSION_DRIVER` | `database` / `file` | Driver penyimpanan sesi login. `database` direkomendasikan untuk stabilitas multi-perangkat. |
| `SESSION_LIFETIME` | `120` | Durasi sesi login dalam menit sebelum kedaluwarsa jika tidak aktif. |
| `CACHE_STORE` | `file` / `database` | Tempat penyimpanan cache query dan konfigurasi. |
| `QUEUE_CONNECTION` | `sync` | Antrean proses pengiriman (gunakan `sync` untuk eksekusi langsung). |

---

## 4. INTEGRASI GOOGLE OAUTH 2.0 (SIGN IN WITH GOOGLE)

Dapatkan kredensial ini melalui [Google Cloud Console](https://console.cloud.google.com/):

| Variabel | Contoh Nilai | Penjelasan |
| :--- | :--- | :--- |
| `GOOGLE_CLIENT_ID` | `123456789-xyz.apps.googleusercontent.com` | Client ID OAuth 2.0 dari Google Cloud Credentials. |
| `GOOGLE_CLIENT_SECRET` | `GOCSPX-abc123def456` | Client Secret dari Google Cloud Credentials. |
| `GOOGLE_REDIRECT_URI` | `${APP_URL}/penyewa/auth/google/callback` | Callback URL resmi penerima token otentikasi Google. |

---

## 5. INTEGRASI SIGN IN WITH APPLE (APPLE ID)

Dapatkan kredensial ini melalui [Apple Developer Account](https://developer.apple.com/):

| Variabel | Contoh Nilai | Penjelasan |
| :--- | :--- | :--- |
| `APPLE_CLIENT_ID` | `com.kosku.web.auth` | Services ID yang dibuat di Apple Developer Portal. |
| `APPLE_TEAM_ID` | `A1B2C3D4E5` | 10 digit Apple Developer Team ID Anda. |
| `APPLE_KEY_ID` | `K123456789` | 10 digit Key ID untuk Sign in with Apple Key. |
| `APPLE_PRIVATE_KEY` | Isi teks file `.p8` | Private key file `.p8` yang diunduh dari Apple. |
| `APPLE_CLIENT_SECRET` | *(Opsional)* | Nilai JWT client secret jika di-generate manual. |
| `APPLE_REDIRECT_URI` | `${APP_URL}/penyewa/auth/apple/callback` | URL penerima respon callback Apple ID. |

---

## 6. WHATSAPP GATEWAY (FONNTE API)

KosKu mendukung pengiriman pesan langsung via **WhatsApp Web (Direct Click - Gratis)** dan **Fonnte API Gateway (Latar Belakang)**.

| Variabel | Contoh Nilai | Penjelasan |
| :--- | :--- | :--- |
| `FONNTE_TOKEN` | `2a9b3c4d5e...` | API Token Fonnte. Dapat juga diisi langsung melalui menu **Admin &rarr; Pengaturan**. |
| `DEFAULT_ADMIN_WA` | `6281234567890` | Nomor WhatsApp pengelola untuk menerima chat dari calon penyewa di landing page. |

---

## 7. EMAIL PEMBERITAHUAN (SMTP - OPSIONAL)

| Variabel | Contoh Nilai | Penjelasan |
| :--- | :--- | :--- |
| `MAIL_MAILER` | `smtp` | Protokol email. |
| `MAIL_HOST` | `mail.domainanda.com` / `smtp.gmail.com` | Server host email. |
| `MAIL_PORT` | `465` / `587` | Port SMTP (465 untuk SSL, 587 untuk TLS). |
| `MAIL_USERNAME` | `notifikasi@domainanda.com` | Username / email pengirim. |
| `MAIL_PASSWORD` | `PasswordEmailAnda` | Password email pengirim / App Password. |
| `MAIL_ENCRYPTION` | `ssl` / `tls` | Enkripsi email. |
| `MAIL_FROM_ADDRESS` | `no-reply@domainanda.com` | Alamat email yang tampil di penerima. |
| `MAIL_FROM_NAME` | `"KosKu Residence"` | Nama pengirim email. |
