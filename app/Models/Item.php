<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{    
    protected $fillable = ['name', 'stock', 'description', 'kategori_id'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
