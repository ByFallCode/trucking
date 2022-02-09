<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOthersColumnsToCarrierPaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('carrier_pays', function (Blueprint $table) {
            $table->integer("insurance")->nullable();
            $table->integer("repair")->nullable();
            $table->integer("fuel")->nullable();
            $table->integer("parts")->nullable();
            $table->integer("labor")->nullable();
            $table->integer("truckPayment")->nullable();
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
