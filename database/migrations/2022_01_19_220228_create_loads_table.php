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

            $table->string("loadNumber", 55)->unique();

            $table->unsignedBigInteger('shipper_id')->nullable();
            $table->foreign('shipper_id')
                ->references('id')
                ->on('shippers')->onDelete('cascade');

            $table->unsignedBigInteger('driver_id')->nullable();
            $table->foreign('driver_id')
                ->references('id')
                ->on('drivers')->onDelete('cascade');

            $table->unsignedBigInteger('truck_id')->nullable();
            $table->foreign('truck_id')
                ->references('id')
                ->on('trucks')->onDelete('cascade');

            $table->unsignedBigInteger('carrier_id')->nullable();
            $table->foreign('carrier_id')
                ->references('id')
                ->on('carriers')->onDelete('cascade');

            $table->unsignedBigInteger('pickFrom_id')->nullable();
            $table->foreign('pickFrom_id')
                ->references('id')
                ->on('pick_froms')->onDelete('cascade');

            $table->string("PF_timeIn")->nullable();

            $table->string("PF_timeOut")->nullable();

            $table->date("PF_pickDate")->nullable();


            $table->unsignedBigInteger('destination_id')->nullable();
            $table->foreign('destination_id')
                ->references('id')
                ->on('destinations')->onDelete('cascade');

            $table->string("D_timeIn")->nullable();

            $table->string("D_timeOut")->nullable();

            $table->date("D_dropDate")->nullable();


            $table->float("rate");

            $table->float("miles");

            $table->boolean("paid")->default(false);

            $table->text("notes")->nullable();

            $table->string('rateConfirmation')->nullable();
            $table->string('buildOfLoading')->nullable();
            $table->string('invoice')->nullable();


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
