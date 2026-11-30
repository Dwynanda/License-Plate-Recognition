<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    public $timestamps = false;

    protected $fillable = [
        'id_transaksi', 'metode_pembayaran', 'status_pembayaran', 'uang_diterima', 'kembalian', 'waktu_pembayaran'
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Deteksi::class, 'id_transaksi');
    }
}
