<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $fillable = [
        'categoria',
        'descripcion'
    ];

    public function platillos()
    {
        return $this->hasMany(Platillo::class);
    }
}