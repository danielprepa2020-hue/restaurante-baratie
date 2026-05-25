<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orden extends Model
{
protected $table = 'ordenes';
   protected $fillable = [
    'user_id',
    'estado',
    'total'
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetalleOrden::class);
    }
}