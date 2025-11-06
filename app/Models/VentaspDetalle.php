<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VentaspDetalle extends Model
{
    use HasFactory;

    protected $table = 'ventasp_detalles'; // 👈 nombre exacto de la tabla

    protected $fillable = [
        'ventasp_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
    ];

    public function venta()
    {
        return $this->belongsTo(Ventasp::class, 'ventasp_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
