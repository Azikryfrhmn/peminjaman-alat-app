<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (! Schema::hasColumn('borrowings', 'tanggal_pinjam')) {
                $table->date('tanggal_pinjam')->nullable()->after('tanggal_pengajuan');
            }

            if (! Schema::hasColumn('borrowings', 'tanggal_kembali')) {
                $table->date('tanggal_kembali')->nullable()->after('tanggal_pinjam');
            }
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $drops = [];

            if (Schema::hasColumn('borrowings', 'tanggal_pinjam')) {
                $drops[] = 'tanggal_pinjam';
            }

            if (Schema::hasColumn('borrowings', 'tanggal_kembali')) {
                $drops[] = 'tanggal_kembali';
            }

            if ($drops !== []) {
                $table->dropColumn($drops);
            }
        });
    }
};
