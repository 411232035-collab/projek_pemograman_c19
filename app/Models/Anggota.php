<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'nim', 'email', 'no_telpon', 'alamat'])]
class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = ['nama', 'nim', 'email', 'no_telpon', 'alamat'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the kehadiran records for this anggota.
     */
    public function kehadiran(): HasMany
    {
        return $this->hasMany(Kehadiran::class);
    }

    /**
     * Get the pembayaran records for this anggota.
     */
    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    /**
     * Calculate total payments made by this anggota.
     */
    public function totalPembayaran(): float
    {
        return $this->pembayaran()
            ->where('status', 'lunas')
            ->sum('jumlah');
    }
}
