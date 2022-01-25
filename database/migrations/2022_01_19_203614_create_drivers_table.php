<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDriversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string("firstName", 55);
            $table->string("lastName", 55);
            $table->string("telephone", 55);
            $table->string("email", 55);
            $table->unsignedBigInteger('truck_id')->nullable();
            $table->foreign('truck_id')
                ->references('id')
                ->on('trucks')->onDelete('cascade');
            $table->string("fuelCard", 55);
            $table->text("notes")->nullable();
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
        Schema::dropIfExists('drivers');
    }
}
