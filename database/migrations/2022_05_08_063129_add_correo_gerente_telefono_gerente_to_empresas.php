<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCorreoGerenteTelefonoGerenteToEmpresas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('empresas', function (Blueprint $table) {
            //
            $table->text('correo_gerente')->nullable()->after('gerente');
            $table->text('telefono_gerente')->nullable()->after('gerente');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('empresas', function (Blueprint $table) {
            //
            $table->dropColumn('correo_gerente');
            $table->dropColumn('telefono_gerente');
        });
    }
}
