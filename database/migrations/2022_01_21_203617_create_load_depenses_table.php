<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoadDepensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('load_depenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('load_id')->nullable();
            $table->foreign('load_id')
                ->references('id')
                ->on('loads')->onDelete('cascade');
            $table->float("fuel")->nullable();
            $table->float("repair")->nullable();
            $table->float("Trailer")->nullable();
            $table->float("truckWash")->nullable();
            $table->float("driverAdvancePay")->nullable();
            $table->float("materiel")->nullable();
            $table->float("lateFee")->nullable();
            $table->float("bankFeeFactoring")->nullable();
            $table->float("lumper")->nullable();
            $table->unsignedBigInteger('user_created')->nullable()->references('id')->on('users');
            $table->unsignedBigInteger('user_modified')->nullable()->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('load_depenses');
    }
}
