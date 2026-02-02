<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateControlFinancieroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('control_financiero', function (Blueprint $table) {
            $table->id();
            $table->integer('subcategoria_item_id');
            $table->integer('planb_cuenta_id');
            $table->string('articulo');
            $table->integer('formas_pago_id');
            $table->integer('banco_id');
            $table->integer('centro_costo_id');
            $table->integer('cliente_proveedor_id');
            $table->integer('valor');
            $table->date('fecha_pago');
            $table->integer('acumulado');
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
        Schema::dropIfExists('control_financiero');
    }
}
