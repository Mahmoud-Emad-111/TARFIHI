<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->longText('type');
            $table->string('slug');
            $table->integer('tag')->nullable();
            $table->decimal('price',28, 8)->default(0)->nullable();
            $table->string('expiration_date');
            $table->string('expiration_day');
            $table->string('property_listing');
            $table->string('listings');
            $table->string('featured_property');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('plans');
    }
};
