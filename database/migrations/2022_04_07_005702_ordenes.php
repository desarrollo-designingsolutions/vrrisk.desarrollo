<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Ordenes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ordenes', function (Blueprint $table){
            $table->id();
            $table->integer('empresa_id');
            $table->integer('proveedor_id');
            $table->date('fecha_elaboracion');
            $table->integer('no_cotizacion');
            $table->string('tipo_orden');
            $table->date('fecha_cotizacion');            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ordenes');
    }
}
