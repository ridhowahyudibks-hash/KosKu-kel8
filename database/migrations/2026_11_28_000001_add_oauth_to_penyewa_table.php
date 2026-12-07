<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambah kolom OAuth (Google, Apple) ke tabel penyewa.
     */
    public function up(): void
    {
        Schema::table('penyewa', function (Blueprint $table) {
            // OAuth Social Login fields
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->string('apple_id')->nullable()->unique()->after('google_id');
            $table->string('provider')->nullable()->after('apple_id'); // 'google', 'apple', null = manual register
            $table->string('avatar')->nullable()->after('provider');
            $table->string('provider_token', 1000)->nullable()->after('avatar');
            
            // Make password nullable for OAuth users
            $table->string('password')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penyewa', function (Blueprint $table) {
            $table->dropColumn(['google_id', 'apple_id', 'provider', 'avatar', 'provider_token']);
            $table->string('password')->nullable(false)->change();
        });
    }
};
