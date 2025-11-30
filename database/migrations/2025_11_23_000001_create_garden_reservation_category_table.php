<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('garden_reservation_category')) {
            Schema::create('garden_reservation_category', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('reservation_id')->index();
                $table->unsignedBigInteger('category_id')->index();
                $table->integer('quantity')->default(1);
                $table->decimal('price', 10, 2)->default(0); // price at time of booking
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('garden_reservation_category')) {
            Schema::dropIfExists('garden_reservation_category');
        }
    }
};
