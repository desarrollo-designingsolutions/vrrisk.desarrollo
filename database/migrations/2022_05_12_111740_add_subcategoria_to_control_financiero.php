<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSubcategoriaToControlFinanciero extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('control_financiero', function (Blueprint $table) {
            //
            $table->integer('subcategoria_id')->after('id');
            $table->string('mes')->after('valor');
            $table->integer('ano')->after('valor');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('control_financiero', function (Blueprint $table) {
            //
            $table->dropColumn('subcategoria_id');
            $table->dropColumn('mes');
            $table->dropColumn('ano');
        });
    }
}
