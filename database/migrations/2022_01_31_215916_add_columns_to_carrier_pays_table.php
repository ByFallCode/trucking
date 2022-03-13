<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToCarrierPaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('carrier_pays', function (Blueprint $table) {
            $table->enum("balancePay",['K2M', 'ARM LOGISTICS']);
            $table->integer("lumper")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('carrier_pays', function (Blueprint $table) {
            //
        });
    }
}
