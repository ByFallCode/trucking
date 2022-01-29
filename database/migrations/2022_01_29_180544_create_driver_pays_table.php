<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDriverPaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('driver_pays', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('load_id')->nullable();
            $table->foreign('load_id')
                ->references('id')
                ->on('loads')->onDelete('cascade');
            $table->enum("paymentMethod",['miles', 'load', 'percent']);
            $table->unsignedBigInteger("amount");
            $table->integer("trailerPay")->nullable();
            $table->integer("fuel")->nullable();
            $table->integer("advance")->nullable();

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
        Schema::dropIfExists('driver_pays');
    }
}
