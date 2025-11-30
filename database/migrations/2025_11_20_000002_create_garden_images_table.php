<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('garden_images')) {
            Schema::create('garden_images', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('garden_id')->index();
                $table->string('image')->nullable();
                $table->timestamps();
            });
            return;
        }

        Schema::table('garden_images', function (Blueprint $table) {
            if (! Schema::hasColumn('garden_images', 'garden_id')) $table->unsignedBigInteger('garden_id')->index();
            if (! Schema::hasColumn('garden_images', 'image')) $table->string('image')->nullable();
        });
    }

    public function down()
    {
        if (Schema::hasTable('garden_images')) {
            Schema::dropIfExists('garden_images');
        }
    }
};
