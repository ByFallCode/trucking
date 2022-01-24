<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loads', function (Blueprint $table) {
            $table->id();

            $table->string("loadNumber", 55);

            $table->enum("loadType", ['entry', 'return']);

            $table->unsignedBigInteger('shipper_id')->nullable();
            $table->foreign('shipper_id')
                ->references('id')
                ->on('shippers')->onDelete('cascade');

            $table->unsignedBigInteger('driver_id')->nullable();
            $table->foreign('driver_id')
                ->references('id')
                ->on('drivers')->onDelete('cascade');

            $table->string("trailerNumber", 55);

            $table->string("timeIn", 10);

            $table->unsignedBigInteger('pickFrom_id')->nullable();
            $table->foreign('pickFrom_id')
                ->references('id')
                ->on('pick_froms')->onDelete('cascade');

            $table->date("pickDate");

            $table->unsignedBigInteger('destination_id')->nullable();
            $table->foreign('destination_id')
                ->references('id')
                ->on('destinations')->onDelete('cascade');

            $table->unsignedBigInteger('truck_id')->nullable();
            $table->foreign('truck_id')
                ->references('id')
                ->on('trucks')->onDelete('cascade');

            $table->string("timeOut");

            $table->date("dropDate");

            $table->float("rate");

            $table->float("miles");

            $table->enum("paymentMethod", ['miles', 'load', 'percent']);

            $table->float("amount");

            $table->float("total");

            $table->boolean("paid")->default(false);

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
        Schema::dropIfExists('loads');
    }
}
