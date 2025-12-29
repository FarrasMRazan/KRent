<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rental extends Model
{
    use HasFactory;
    const STATUS_PENDING = 'pending';
    const STATUS_SUCCESS = 'settlement';
    const STATUS_EXPIRED = 'expire';
    const STATUS_CANCEL  = 'cancel';
    protected $fillable = [
        'order_id',
        'user_id',
        'clothe_id',
        'start_date',
        'duration',
        'total_price',
        'status_payment',
        'status_barang',
        'snap_token',
    ];
    
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    // Relasi ke Baju (Clothe)
    public function clothe()
    {
        return $this->belongsTo(Clothe::class);
    }

    // Fungsi tambahan: Menghitung berapa hari sewa (untuk tampilan di invoice/dashboard)
    public function getDurationAttribute()
    {
        return $this->start_date->diffInDays($this->end_date) ?: 1;
    }
}