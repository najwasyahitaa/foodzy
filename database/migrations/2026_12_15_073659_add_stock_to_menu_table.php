<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('menu', 'stock')) {
            Schema::table('menu', function (Blueprint $table) {
                $table->unsignedInteger('stock')->default(0)->after('price');
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom stock agar data stok tidak terhapus
        // jika migrasi di-rollback.
    }
};