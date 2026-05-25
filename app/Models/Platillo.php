<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Platillo;
use App\Models\Categoria;

class Platillo extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'disponible',
        'categoria_id'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetalleOrden::class);
    }
}