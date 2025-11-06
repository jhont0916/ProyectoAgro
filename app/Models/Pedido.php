<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'productor_id',
    'total',
    'factura_fecha',
];

protected $casts = [
    'factura_fecha' => 'datetime',
];

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

    // Relación: un pedido pertenece a un cliente
    public function cliente()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación: un pedido pertenece a un productor
    public function productor()
    {
        return $this->belongsTo(User::class, 'productor_id');
    }

    // Relación: un pedido tiene muchos detalles
    public function detalles()
    {
        return $this->hasMany(PedidoDetalle::class);
    }
}
    