<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('contactos', function (Blueprint $table) {
        $table->boolean('respondido')->default(0); // 0 = no respondido, 1 = respondido
    });
}

public function down()
{
    Schema::table('contactos', function (Blueprint $table) {
        $table->dropColumn('respondido');
    });
}

};
