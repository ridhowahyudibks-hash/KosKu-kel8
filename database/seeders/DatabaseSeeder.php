<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Penyewa;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User (FR01)
        User::create([
            'name' => 'Pengelola Kos Griya Putri Berkat Yakin',
            'username' => 'admin',
            'email' => 'admin@griyaputri.com',
            'role' => 'Admin',
            'password' => Hash::make('admin123'),
        ]);

        // 2. Pengaturan
        $settings = [
            'nama_kos' => 'Kos Griya Putri Berkat Yakin',
            'alamat_kos' => 'Jl. Bathin Alam No. 45, Bengkalis, Riau',
            'no_wa_admin' => '6281234567890',
            'nama_pemilik' => 'Pengelola Griya Putri Berkat Yakin',
            'wa_token' => '',
            'no_rekening' => 'BCA 1234-567-890 a/n Kos Griya Putri Berkat Yakin',
        ];
        foreach ($settings as $k => $v) {
            Pengaturan::setVal($k, $v);
        }

        // 3. Kamar (FR02)
        $kamarA01 = Kamar::create([
            'nomor_kamar' => 'A-01',
            'status_kamar' => 'Terisi',
            'harga_kamar' => 750000,
            'fasilitas' => 'AC, Kamar Mandi Dalam, Kasur Springbed, Lemari Pakaian, Meja Kerja, WiFi',
            'tipe_kamar' => 'VIP',
            'keterangan' => 'Kamar luas di lantai 1 dekat taman',
        ]);

        Kamar::create([
            'nomor_kamar' => 'A-02',
            'status_kamar' => 'Kosong',
            'harga_kamar' => 750000,
            'fasilitas' => 'AC, Kamar Mandi Dalam, Kasur Springbed, Lemari Pakaian, Meja Kerja, WiFi',
            'tipe_kamar' => 'VIP',
            'keterangan' => 'Kamar sejuk di lantai 1',
        ]);

        $kamarB01 = Kamar::create([
            'nomor_kamar' => 'B-01',
            'status_kamar' => 'Terisi',
            'harga_kamar' => 550000,
            'fasilitas' => 'Kipas Angin, Kamar Mandi Dalam, Kasur Busa, Lemari Pakaian, WiFi',
            'tipe_kamar' => 'Reguler',
            'keterangan' => 'Kamar lantai 2 pencahayaan bagus',
        ]);

        $kamarB02 = Kamar::create([
            'nomor_kamar' => 'B-02',
            'status_kamar' => 'Booking',
            'harga_kamar' => 550000,
            'fasilitas' => 'Kipas Angin, Kamar Mandi Dalam, Kasur Busa, Lemari Pakaian, WiFi',
            'tipe_kamar' => 'Reguler',
            'keterangan' => 'Kamar lantai 2 tenang',
        ]);

        Kamar::create([
            'nomor_kamar' => 'C-01',
            'status_kamar' => 'Kosong',
            'harga_kamar' => 450000,
            'fasilitas' => 'Kipas Angin, Kamar Mandi Luar, Kasur Busa, Lemari Pakaian, WiFi',
            'tipe_kamar' => 'Hemat',
            'keterangan' => 'Kamar lantai 2 praktis & bersih',
        ]);

        Kamar::create([
            'nomor_kamar' => 'C-02',
            'status_kamar' => 'Kosong',
            'harga_kamar' => 450000,
            'fasilitas' => 'Kipas Angin, Kamar Mandi Luar, Kasur Busa, Lemari Pakaian, WiFi',
            'tipe_kamar' => 'Hemat',
            'keterangan' => 'Kamar lantai 2 harga terjangkau',
        ]);

        // 4. Penyewa (FR03)
        $penyewa1 = Penyewa::create([
            'nama_penyewa' => 'Ridho Wahyudi',
            'no_telepon'   => '081268492029',
            'email'        => 'ridho@kosku.com',
            'password'     => Hash::make('penyewa123'),
            'alamat'       => 'Jl. Pramuka No. 12, Bengkalis',
            'kamar_id'     => $kamarA01->id,
            'tanggal_masuk'=> '2026-09-01',
            'status_sewa'  => 'Aktif',
        ]);

        $penyewa2 = Penyewa::create([
            'nama_penyewa' => 'Risa Salsabilla',
            'no_telepon'   => '085278129049',
            'email'        => 'risa@kosku.com',
            'password'     => Hash::make('penyewa123'),
            'alamat'       => 'Jl. Bantan No. 8, Bengkalis',
            'kamar_id'     => $kamarB01->id,
            'tanggal_masuk'=> '2026-09-15',
            'status_sewa'  => 'Aktif',
        ]);

        // 5. Booking (FR05)
        Booking::create([
            'kamar_id' => $kamarB02->id,
            'nama_pemesan' => 'Badrun Nur Ihsan',
            'no_telepon' => '082283912021',
            'tanggal_booking' => '2026-10-05',
            'tanggal_rencana_masuk' => '2026-11-01',
            'status_booking' => 'Disetujui',
            'jumlah_dp' => 200000,
            'catatan' => 'Booking kamar B-02 rencana masuk awal November',
        ]);

        // 6. Pembayaran (FR04)
        $bayar1 = Pembayaran::create([
            'penyewa_id' => $penyewa1->id,
            'kamar_id' => $kamarA01->id,
            'tanggal_bayar' => '2026-10-01',
            'jumlah_bayar' => 750000,
            'status_bayar' => 'Lunas',
            'bulan_tagihan' => 'Oktober 2026',
            'metode_bayar' => 'Transfer BCA',
            'keterangan' => 'Sewa Kamar A-01 Periode Oktober',
        ]);

        $bayar2 = Pembayaran::create([
            'penyewa_id' => $penyewa2->id,
            'kamar_id' => $kamarB01->id,
            'tanggal_bayar' => '2026-10-03',
            'jumlah_bayar' => 550000,
            'status_bayar' => 'Lunas',
            'bulan_tagihan' => 'Oktober 2026',
            'metode_bayar' => 'QRIS',
            'keterangan' => 'Sewa Kamar B-01 Periode Oktober',
        ]);

        // 7. Transaksi (FR07)
        Transaksi::create([
            'tanggal_transaksi' => '2026-10-01',
            'jenis_transaksi' => 'Pemasukan',
            'kategori' => 'Pembayaran Sewa',
            'jumlah' => 750000,
            'keterangan' => 'Pembayaran sewa Ridho Wahyudi Kamar A-01',
            'id_referensi' => $bayar1->id,
        ]);

        Transaksi::create([
            'tanggal_transaksi' => '2026-10-03',
            'jenis_transaksi' => 'Pemasukan',
            'kategori' => 'Pembayaran Sewa',
            'jumlah' => 550000,
            'keterangan' => 'Pembayaran sewa Risa Salsabilla Kamar B-01',
            'id_referensi' => $bayar2->id,
        ]);

        Transaksi::create([
            'tanggal_transaksi' => '2026-10-05',
            'jenis_transaksi' => 'Pemasukan',
            'kategori' => 'Uang Muka DP',
            'jumlah' => 200000,
            'keterangan' => 'DP Booking Badrun Nur Ihsan Kamar B-02',
        ]);

        Transaksi::create([
            'tanggal_transaksi' => '2026-10-04',
            'jenis_transaksi' => 'Pengeluaran',
            'kategori' => 'Tagihan Listrik & WiFi',
            'jumlah' => 320000,
            'keterangan' => 'Pembayaran tagihan listrik token dan paket internet kos',
        ]);

        // 8. Notifikasi (FR06)
        Notifikasi::create([
            'penyewa_id' => $penyewa1->id,
            'no_telepon' => '081268492029',
            'jenis_pesan' => 'Kwitansi',
            'isi_pesan' => 'Halo Ridho Wahyudi, pembayaran kos A-01 untuk Oktober 2026 sebesar Rp 750.000 telah kami terima. Terima kasih!',
            'status_kirim' => 'Terkirim',
            'tanggal_kirim' => now(),
        ]);

        Notifikasi::create([
            'penyewa_id' => $penyewa2->id,
            'no_telepon' => '085278129049',
            'jenis_pesan' => 'Kwitansi',
            'isi_pesan' => 'Halo Risa Salsabilla, pembayaran kos B-01 untuk Oktober 2026 sebesar Rp 550.000 telah kami terima. Terima kasih!',
            'status_kirim' => 'Terkirim',
            'tanggal_kirim' => now(),
        ]);
    }
}
