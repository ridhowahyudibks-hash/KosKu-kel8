<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabel Kamar (FR02)
        Schema::create('kamar', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_kamar')->unique();
            $table->string('status_kamar')->default('Kosong'); // Kosong, Terisi, Booking
            $table->decimal('harga_kamar', 12, 2);
            $table->text('fasilitas')->nullable();
            $table->string('tipe_kamar')->default('Standar');
            $table->string('foto')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 2. Tabel Penyewa (FR03)
        Schema::create('penyewa', function (Blueprint $table) {
            $table->id();
            $table->string('nama_penyewa');
            $table->string('no_telepon');
            $table->text('alamat')->nullable();
            $table->foreignId('kamar_id')->nullable()->constrained('kamar')->nullOnDelete();
            $table->date('tanggal_masuk')->nullable();
            $table->string('status_sewa')->default('Aktif'); // Aktif, Keluar
            $table->timestamps();
        });

        // 3. Tabel Booking (FR05)
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyewa_id')->nullable()->constrained('penyewa')->nullOnDelete();
            $table->foreignId('kamar_id')->constrained('kamar')->cascadeOnDelete();
            $table->string('nama_pemesan');
            $table->string('no_telepon');
            $table->date('tanggal_booking');
            $table->date('tanggal_rencana_masuk')->nullable();
            $table->string('status_booking')->default('Menunggu Verifikasi'); // Menunggu Verifikasi, Disetujui, Ditolak
            $table->decimal('jumlah_dp', 12, 2)->default(0);
            $table->string('bukti_bayar')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 4. Tabel Pembayaran (FR04)
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyewa_id')->constrained('penyewa')->cascadeOnDelete();
            $table->foreignId('kamar_id')->constrained('kamar')->cascadeOnDelete();
            $table->date('tanggal_bayar');
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('status_bayar')->default('Lunas'); // Lunas, Belum Lunas
            $table->string('bulan_tagihan');
            $table->string('metode_bayar')->default('Transfer');
            $table->string('bukti_pembayaran')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 5. Tabel Transaksi (FR07)
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_transaksi');
            $table->string('jenis_transaksi'); // Pemasukan, Pengeluaran
            $table->string('kategori');
            $table->decimal('jumlah', 12, 2);
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('id_referensi')->nullable();
            $table->timestamps();
        });

        // 6. Tabel Notifikasi (FR06)
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyewa_id')->nullable()->constrained('penyewa')->nullOnDelete();
            $table->string('no_telepon');
            $table->string('jenis_pesan'); // Tagihan, Kwitansi, Konfirmasi Booking, Informasi
            $table->text('isi_pesan');
            $table->string('status_kirim')->default('Terkirim'); // Terkirim, Gagal
            $table->timestamp('tanggal_kirim')->useCurrent();
            $table->timestamps();
        });

        // 7. Tabel Pengaturan
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('kunci')->unique();
            $table->text('nilai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('booking');
        Schema::dropIfExists('penyewa');
        Schema::dropIfExists('kamar');
    }
};
