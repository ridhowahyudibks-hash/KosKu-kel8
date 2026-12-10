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
        Schema::table('penyewa', function (Blueprint $table) {
            if (!Schema::hasColumn('penyewa', 'foto_ktp')) {
                $table->string('foto_ktp')->nullable()->after('alamat');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penyewa', function (Blueprint $table) {
            if (Schema::hasColumn('penyewa', 'foto_ktp')) {
                $table->dropColumn('foto_ktp');
            }
        });
    }
};
