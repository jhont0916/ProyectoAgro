<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ventasp extends Model
{
    use HasFactory;

    protected $table = 'ventasp'; // 👈 fuerza a usar esta tabla

    protected $fillable = [
        'cliente',
        'productor_id',
        'cantidad',
        'precio',
        'total',
        'producto_id',
        'fecha_factura', // 👈 agregado
    ];

    // 👇 convierte automáticamente fecha_factura en instancia de Carbon
    protected $casts = [
        'fecha_factura' => 'datetime',
    ];

    public function detalles()
    {
        return $this->hasMany(VentaspDetalle::class, 'ventasp_id');
    }

    public function productor()
    {
        return $this->belongsTo(User::class, 'productor_id');
    }
}
