<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contacto extends Model
{

     use HasFactory;

    protected $fillable = [
         'nombres',
    'correo',
    'telefono',
    'mensaje',
    'respuesta',
    'respondido',
    ];

    public function up()
{
    Schema::create('contactos', function (Blueprint $table) {
        $table->id();
        $table->string('nombres');
        $table->string('telefono')->nullable();
        $table->string('correo');
        $table->text('mensaje');
        $table->timestamps();
    });
//
}
}