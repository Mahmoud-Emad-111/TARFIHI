<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('garden_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('garden_id');
            $table->string('image');
            $table->timestamps();
            $table->foreign('garden_id')->references('id')->on('gardens')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('garden_images');
    }
};
