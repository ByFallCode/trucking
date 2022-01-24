<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePenalitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('penalities', function (Blueprint $table) {
            $table->id();
            $table->string("selectType", 55);
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->foreign('driver_id')
                ->references('id')
                ->on('drivers')->onDelete('cascade');
            $table->unsignedBigInteger('load_id')->nullable();
            $table->foreign('load_id')
                ->references('id')
                ->on('loads')->onDelete('cascade');
            $table->enum("typePenality", ['Update at shipper', 'Update ETA after 6 hours', 'Update at receiver', 'Update at return shipper',
                'Update after 6 hours return', 'Update back to shipper', 'Late fees moye changé']);
            $table->float("penality");
            $table->float("leftWith");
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
        Schema::dropIfExists('penalities');
    }
}
