<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('garden_messages')) {
            Schema::create('garden_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('garden_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('type')->default('rate'); // rate, complaint
                $table->text('message');
                $table->boolean('visible')->default(true); // for frontend listing (rates visible)
                $table->boolean('seen')->default(false);
                $table->timestamps();

                $table->foreign('garden_id')->references('id')->on('gardens')->onDelete('cascade');
                // user_id refers to users table if exists; make nullable and no FK to avoid issues
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('garden_messages');
    }
};
