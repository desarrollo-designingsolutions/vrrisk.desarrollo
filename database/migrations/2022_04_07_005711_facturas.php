<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Facturas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('facturas', function (Blueprint $table){
            $table->id();
            $table->integer('proveedor_id');
            $table->integer('empresa_id');
            $table->text('no_factura');
            $table->date('fecha_factura');  
            $table->date('fecha_servicio');  
            $table->integer('orden_id');
            $table->text('path_document');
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
        Schema::dropIfExists('facturas');
    }
}
