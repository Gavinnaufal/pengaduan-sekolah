<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengaduan extends Model
{
    use HasFactory;

    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_PROSES = 'proses';
    public const STATUS_SELESAI = 'selesai';

    protected $table = 'pengaduan';
    protected $primaryKey = 'id_pengaduan';

    protected $fillable = [
        'nis',
        'id_kategori',
        'jenis_sarana',
        'tingkat_keparahan',
        'lokasi',
        'keterangan',
        'gambar',
        'status',
        'feedback',
        'processed_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'processed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function tanggapan(): HasMany
    {
        return $this->hasMany(Tanggapan::class, 'id_pengaduan', 'id_pengaduan');
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_DITOLAK,
            self::STATUS_MENUNGGU,
            self::STATUS_PROSES,
            self::STATUS_SELESAI,
        ];
    }

    public static function keparahanOptions(): array
    {
        return ['parah', 'sedang', 'biasa'];
    }
}
