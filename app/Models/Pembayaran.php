<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['anggota_id', 'jumlah', 'tanggal_bayar', 'bulan', 'tahun', 'status', 'keterangan'])]
class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = ['anggota_id', 'jumlah', 'tanggal_bayar', 'bulan', 'tahun', 'status', 'keterangan'];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'tanggal_bayar' => 'date',
        'tahun' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the anggota that owns the pembayaran.
     */
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    /**
     * Check if the payment is paid off (lunas).
     */
    public function isLunas(): bool
    {
        return $this->status === 'lunas';
    }

    /**
     * Scope to filter by paid payments only.
     */
    public function scopeLunas($query)
    {
        return $query->where('status', 'lunas');
    }
}
