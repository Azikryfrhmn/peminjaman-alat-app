<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Borrowing extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DIPINJAM = 'dipinjam';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_PENGEMBALIAN = 'pengembalian';
    public const STATUS_SELESAI = 'selesai';

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_pengajuan' => 'datetime',
        'tanggal_disetujui' => 'datetime',
        'tanggal_ditolak' => 'datetime',
        'tanggal_pengembalian_diajukan' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    protected $fillable = [
        'user_id',
        'nama_peminjam',
        'tool_id',
        'status',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tanggal_pengajuan',
        'tanggal_disetujui',
        'tanggal_ditolak',
        'tanggal_pengembalian_diajukan',
        'tanggal_selesai',
        'alasan_ditolak',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tool()
    {
        return $this->belongsTo(Tool::class);
    }

    public function canTransitionTo(string $targetStatus): bool
    {
        $allowedTransitions = [
            self::STATUS_MENUNGGU => [self::STATUS_DIPINJAM, self::STATUS_DITOLAK],
            self::STATUS_DIPINJAM => [self::STATUS_PENGEMBALIAN],
            self::STATUS_PENGEMBALIAN => [self::STATUS_SELESAI],
        ];

        return in_array($targetStatus, $allowedTransitions[$this->status] ?? [], true);
    }
}
