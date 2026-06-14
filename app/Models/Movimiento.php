<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    protected $fillable = ['producto_id', 'cantidad', 'precio_unitario', 'tipo'];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}