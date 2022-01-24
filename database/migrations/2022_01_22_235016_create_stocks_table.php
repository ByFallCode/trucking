<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();

            $table->enum("loadType", ['entry', 'return']);

            $table->string("loadNumber", 55);

            $table->unsignedBigInteger('driver_id')->nullable();
            $table->foreign('driver_id')
                ->references('id')
                ->on('drivers')->onDelete('cascade');

            $table->unsignedBigInteger('shipper_id')->nullable();
            $table->foreign('shipper_id')
                ->references('id')
                ->on('shippers')->onDelete('cascade');

            $table->string("timeIn", 10);

            $table->unsignedBigInteger('pickFrom_id')->nullable();
            $table->foreign('pickFrom_id')
                ->references('id')
                ->on('pick_froms')->onDelete('cascade');

            $table->unsignedBigInteger('destination_id')->nullable();
            $table->foreign('destination_id')
                ->references('id')
                ->on('destinations')->onDelete('cascade');

            $table->date("pickDate");

            $table->boolean("state")->default(false)->nullable();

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
        Schema::dropIfExists('stocks');
    }
}
