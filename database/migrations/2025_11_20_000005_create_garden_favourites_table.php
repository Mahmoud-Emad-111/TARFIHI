<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('garden_favourites')) {
            Schema::create('garden_favourites', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('garden_id')->index();
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('garden_favourites')) {
            Schema::dropIfExists('garden_favourites');
        }
    }
};
