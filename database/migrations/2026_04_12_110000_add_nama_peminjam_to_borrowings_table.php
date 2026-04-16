<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('borrowings', 'nama_peminjam')) {
            Schema::table('borrowings', function (Blueprint $table) {
                $table->string('nama_peminjam')->nullable()->after('user_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('borrowings', 'nama_peminjam')) {
            Schema::table('borrowings', function (Blueprint $table) {
                $table->dropColumn('nama_peminjam');
            });
        }
    }
};
