<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update data lama supaya sesuai enum baru
        DB::table('pinjamans')
            ->whereNotIn('status', ['pending','dipinjam','diproses','diterima'])
            ->update(['status' => 'pending']);

        // Ubah enum
        Schema::table('pinjamans', function (Blueprint $table) {
            $table->enum('status', ['pending','dipinjam','diproses','diterima'])
                  ->default('pending')
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('pinjamans', function (Blueprint $table) {
            $table->enum('status', ['pending','diproses','diterima'])
                  ->default('pending')
                  ->change();
        });
    }
};
