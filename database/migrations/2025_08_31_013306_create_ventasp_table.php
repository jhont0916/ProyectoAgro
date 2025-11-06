<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventasp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('productor_id')->constrained('users')->onDelete('cascade'); // productor dueño de la venta
            $table->string('cliente');
            $table->decimal('total', 12, 2)->default(0); // total general de la venta
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventasp');
    }
};
