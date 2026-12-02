<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Queue extends Model
{
    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'queue_number',
        'patient_name',
        'status',
        'admin_id',
    ];

    /**
     * Relasi: setiap antrian dimiliki/dioperasikan oleh seorang admin (opsional).
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}
