<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClotheSize extends Model
{
    protected $fillable = ['clothe_id', 'size', 'stock'];

    public function clothe()
    {
        return $this->belongsTo(Clothe::class);
    }
}