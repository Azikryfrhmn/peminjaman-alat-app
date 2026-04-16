<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('borrowings', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('tool_id')->constrained()->cascadeOnDelete();

        $table->enum('status', [
            'menunggu',
            'dipinjam',
            'ditolak',
            'pengembalian',
            'selesai'
        ])->default('menunggu');

        $table->timestamp('tanggal_pengajuan')->nullable();
        $table->date('tanggal_pinjam')->nullable();
        $table->date('tanggal_kembali')->nullable();
        $table->timestamp('tanggal_disetujui')->nullable();
        $table->timestamp('tanggal_ditolak')->nullable();
        $table->timestamp('tanggal_pengembalian_diajukan')->nullable();
        $table->timestamp('tanggal_selesai')->nullable();

        $table->text('alasan_ditolak')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
