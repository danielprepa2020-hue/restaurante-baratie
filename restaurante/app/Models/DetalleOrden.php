<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleOrden extends Model
{
    protected $table = 'detalle_ordens';

    protected $fillable = [
        'orden_id',
        'platillo_id',
        'cantidad',
        'precio_unitario',
        'subtotal'
    ];

    public function orden()
    {
        return $this->belongsTo(Orden::class);
    }

    public function platillo()
    {
        return $this->belongsTo(Platillo::class);
    }
}