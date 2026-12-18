<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Permohonan extends Model
{
    public const LABEL_STATUS = [
        'diterima' => 'Diterima',
        'dalam_pengujian' => 'Dalam pengujian',
        'selesai_uji' => 'Selesai uji',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected $table = 'permohonan';

    public $timestamps = false;

    protected $guarded = [];

    protected $attributes = ['status' => 'diterima'];

    public function sampel(): HasMany
    {
        return $this->hasMany(Sampel::class);
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function labelStatus(): string
    {
        return self::LABEL_STATUS[$this->status] ?? $this->status;
    }
}
