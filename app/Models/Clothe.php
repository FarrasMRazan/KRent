<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clothe extends Model
{
    use HasFactory;

    protected $fillable = [
        'character_name',
        'series_name',
        'include_items',
        'image',
        'category_id',
        'price_per_day',
        'description',
        'stok_s',
        'stok_m',
        'stok_l',
        'stok_xl',
        'stok_xxl',
    ];

    // Relasi ke tabel stok per ukuran
    public function sizes()
    {
        return $this->hasMany(ClotheSize::class, 'clothe_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class)->withDefault([
            'name' => 'Umum'
        ]);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
    
    /**
     * Helper untuk menghitung total stok dari semua ukuran
     * Berguna untuk menampilkan stok total di halaman dashboard
     */
    public function getTotalStockAttribute()
    {
        return $this->sizes->sum('stock');
    }
}