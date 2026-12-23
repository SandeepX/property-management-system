<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMunicipalsTable extends Migration
{
    public function up()
    {
        Schema::create('municipals', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->string('municipal_name');
            $table->timestamps();

            $table->foreign('district_id')->references('id')->on('districts')->onDelete('cascade');

        });
    }

    public function down()
    {
        Schema::dropIfExists('municipals');
    }
}
