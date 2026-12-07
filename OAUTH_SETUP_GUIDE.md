# PANDUAN KONFIGURASI GOOGLE OAUTH & SIGN IN WITH APPLE

Aplikasi **KosKu** telah dilengkapi dengan modul autentikasi terintegrasi **Google OAuth 2.0** dan **Sign in with Apple** untuk kemudahan pendaftaran dan login penghuni kos (*tenant*).

Kredensial OAuth tidak disimpan di dalam kode program (*source code*), melainkan melalui *environment variables* di dalam file `.env`. Ikuti panduan langkah-demi-langkah di bawah ini untuk mengaktifkannya.

---

## BAGIAN 1: PANDUAN INTEGRASI GOOGLE OAUTH 2.0

### Langkah 1: Buat Project di Google Cloud Console
1. Buka [Google Cloud Console](https://console.cloud.google.com/).
2. Masuk menggunakan akun Google Anda.
3. Di bagian kiri atas, klik dropdown project dan pilih **New Project**.
4. Beri nama project, misalnya `KosKu Residence`, lalu klik **Create**.

### Langkah 2: Konfigurasi OAuth Consent Screen
1. Buka menu navigasi (garis tiga di kiri atas) &rarr; **APIs & Services** &rarr; **OAuth consent screen**.
2. Pilih User Type: **External**, lalu klik **Create**.
3. Isi informasi aplikasi:
   - **App name**: `KosKu`
   - **User support email**: Email admin/pengelola Anda.
   - **Developer contact information**: Email developer Anda.
4. Klik **Save and Continue**.
5. Pada bagian **Scopes**, klik **Add or Remove Scopes**, centang:
   - `.../auth/userinfo.email`
   - `.../auth/userinfo.profile`
   - `openid`
6. Klik **Update**, lalu klik **Save and Continue**.
7. Pada bagian **Test users** (jika masih status *Testing*), tambahkan email Google yang akan Anda gunakan untuk uji coba login.
8. Klik **Back to Dashboard**. Ketika aplikasi siap go-live publik, klik tombol **Publish App**.

### Langkah 3: Buat OAuth Client ID (Kredensial Web)
1. Buka menu **APIs & Services** &rarr; **Credentials**.
2. Klik tombol **+ CREATE CREDENTIALS** di bagian atas &rarr; pilih **OAuth client ID**.
3. Pada pilihan **Application type**, pilih **Web application**.
4. Beri nama: `KosKu Web Client`.
5. Pada bagian **Authorized JavaScript origins**, tambahkan URL domain Anda:
   - Production: `https://namadomainanda.com`
   - Local: `http://localhost:8000` (atau `http://127.0.0.1:8000`)
6. Pada bagian **Authorized redirect URIs**, tambahkan URL callback resmi KosKu:
   - Production: `https://namadomainanda.com/penyewa/auth/google/callback`
   - Local: `http://localhost:8000/penyewa/auth/google/callback`
7. Klik **Create**.
8. Dialog pop-up akan menampilkan **Your Client ID** dan **Your Client Secret**. Salin kedua nilai tersebut.

### Langkah 4: Masukkan Kredensial ke File .env
Buka file `.env` di server hosting atau lokal Anda, lalu isi:
```env
GOOGLE_CLIENT_ID=masukkan_client_id_dari_google_console.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=masukkan_client_secret_dari_google_console
GOOGLE_REDIRECT_URI="${APP_URL}/penyewa/auth/google/callback"
```

Setelah itu jalankan pembersihan cache:
```bash
php artisan config:clear
```

Sekarang tombol **Lanjutkan dengan Google** pada halaman login dan register penyewa telah aktif dan berfungsi sepenuhnya!

---

## BAGIAN 2: PANDUAN INTEGRASI SIGN IN WITH APPLE

*Catatan: Memerlukan Apple Developer Account (Program Berbayar).*

### Langkah 1: Daftarkan App ID & Services ID di Apple Developer Portal
1. Buka [Apple Developer Portal](https://developer.apple.com/account/) dan login.
2. Buka **Certificates, Identifiers & Profiles** &rarr; **Identifiers**.
3. Klik tombol **+** (tambah identifier baru), pilih **App IDs**, klik *Continue*.
   - Description: `KosKu Main App`
   - Bundle ID: *Explicit*, misal `com.kosku.app`
   - Capabilities: Centang **Sign In with Apple**.
   - Klik **Register**.
4. Kembali ke halaman **Identifiers**, klik tombol **+**, lalu pilih **Services IDs**, klik *Continue*.
   - Description: `KosKu Web Auth`
   - Identifier: misal `com.kosku.web.auth`
   - Centang **Sign In with Apple**, lalu klik tombol **Configure** di sebelahnya.
   - Pilih Primary App ID yang dibuat sebelumnya (`com.kosku.app`).
   - Di bagian **Domains and Subdomains**, masukkan domain Anda (contoh: `namadomainanda.com`, tanpa `https://`).
   - Di bagian **Return URLs**, masukkan callback URL:
     `https://namadomainanda.com/penyewa/auth/apple/callback`
   - Klik **Done**, lalu klik **Continue** dan **Save**.

### Langkah 2: Buat Private Key (.p8) untuk Sign in with Apple
1. Di Apple Developer Portal, buka menu **Keys**.
2. Klik tombol **+** untuk membuat kunci baru.
3. Beri nama Key, misal: `KosKu Auth Key`.
4. Centang **Sign in with Apple**, lalu klik **Configure**.
5. Pilih Primary App ID Anda (`com.kosku.app`), klik **Save**.
6. Klik **Continue**, lalu **Register**.
7. Catat **Key ID** (10 karakter alfanumerik).
8. Unduh file private key (`.p8`). *Perhatian: File ini hanya dapat diunduh SATU KALI oleh Apple. Simpan dengan aman!*

### Langkah 3: Menentukan Nilai Kredensial Apple
Anda membutuhkan 4 parameter:
1. **APPLE_CLIENT_ID**: Services ID yang dibuat di Langkah 1 (contoh: `com.kosku.web.auth`).
2. **APPLE_TEAM_ID**: 10 karakter Team ID Anda (tertera di pojok kanan atas Apple Developer Account).
3. **APPLE_KEY_ID**: 10 karakter Key ID dari Langkah 2.
4. **APPLE_PRIVATE_KEY**: Isi file teks `.p8` yang diunduh (termasuk baris `-----BEGIN PRIVATE KEY-----` dan `-----END PRIVATE KEY-----`).

### Langkah 4: Masukkan Kredensial ke File .env
Buka file `.env`, lalu isi:
```env
APPLE_CLIENT_ID=com.kosku.web.auth
APPLE_TEAM_ID=XXXXXXXXXX
APPLE_KEY_ID=YYYYYYYYYY
APPLE_REDIRECT_URI="${APP_URL}/penyewa/auth/apple/callback"

# Opsional: Jika menggunakan secret JWT yang sudah digenerate:
APPLE_CLIENT_SECRET=masukkan_client_secret_jwt_apple_jika_ada
```

Jalankan pembersihan cache:
```bash
php artisan config:clear
```

### Penanganan Khusus Sign in with Apple yang Sudah Diimplementasikan di KosKu:
1. **Nama Lengkap Hanya Dikirim Sekali**: Apple hanya menyertakan properti `name` pada autentikasi pertama. `SocialiteController` KosKu telah diprogram untuk mendeteksi dan menyimpan nama tersebut ke database, serta mempertahankan data tersebut pada login berikutnya.
2. **Email Private Relay (`@privaterelay.appleid.com`)**: Pengguna Apple yang memilih opsi *"Hide My Email"* tetap dapat mendaftar dan login tanpa masalah. Seluruh notifikasi tagihan dan invoice tetap terhubung ke akun unik tersebut.
3. **Metode Response `form_post`**: Apple mengirimkan respon callback melalui metode HTTP POST. KosKu telah mendaftarkan kedua metode (`POST` dan `GET`) di route callback sehingga kompatibel 100% dengan standar Apple ID.
