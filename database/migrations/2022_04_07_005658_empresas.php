<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Empresas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('empresas', function (Blueprint $table){
            $table->id();
            $table->string('nombre');
            $table->string('nit');
            $table->text('persona_contacto');
            $table->string('cargo');
            $table->string('email');
            $table->string('telefono');
            $table->text('representante');
            $table->string('comision');
            $table->string('codigo de actividad');
            $table->text('gerente');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->integer('cantidad_trabajadores');
            $table->integer('sedes');
            // $table->integer('ciudades'); esta repetida en algun alter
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
        //
        Schema::dropIfExists('empresas');
    }
}
