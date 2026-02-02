<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Proveedores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('proveedores', function (Blueprint $table){
            $table->id();
            $table->string('nombre');
            $table->string('tipo_persona');
            $table->string('nit');
            $table->string('telefono');
            $table->string('contacto');
            $table->string('ciudad');
            $table->string('correo');
            $table->text('direccion');
            $table->string('actividad');
            $table->string('Profesional');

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
        Schema::dropIfExists('proveedores');
    }
}
