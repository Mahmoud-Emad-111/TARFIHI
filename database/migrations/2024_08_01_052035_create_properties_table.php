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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->integer('admin_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->longText('data')->nullable();
            $table->string("title")->nullable();
            $table->string("slug",500)->nullable();
            $table->longText("description")->nullable();
            $table->string("type")->nullable();
            $table->integer("plan_id")->nullable();
            $table->integer("category")->nullable();
            $table->integer("subcategory")->nullable();
            $table->decimal("price",28,8)->nullable();
            $table->decimal("offer_price",28,8)->nullable();
            $table->integer("qty")->nullable();
            $table->string("area")->nullable();
            $table->integer("rooms")->nullable();
            $table->string("address")->nullable();
            $table->string("country")->nullable();
            $table->string("city")->nullable();
            $table->text("amenities")->nullable();
            $table->string("year_build")->nullable();
            $table->string("sqft")->nullable();
            $table->decimal("per_sqft_price",28,8)->nullable();
            $table->string("heating")->nullable();
            $table->string("property_id")->nullable();
            $table->string("area_size")->nullable();
            $table->string("size_prefix")->nullable();
            $table->string("land_area")->nullable();
            $table->string("land_area_side_postfix")->nullable();
            $table->string("bedrooms")->nullable();
            $table->string("bathrooms")->nullable();
            $table->string("bathrooms_sqft")->nullable();
            $table->string("garages")->nullable();
            $table->string("garage_size")->nullable();
            $table->longText("map")->nullable();
            $table->longText("details")->nullable();
            $table->integer("featured")->nullable();
            $table->string("property_attachment")->nullable();
            $table->integer("view")->nullable();
            $table->longText("reject_reason")->nullable();
            $table->longText("book_appointment")->nullable();
            $table->boolean("status")->nullable();
            $table->boolean("admin_permission")->default(1)->nullable();
            $table->boolean("user_permission")->default(1)->nullable();
            $table->string("visual_tour")->nullable();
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
        Schema::dropIfExists('properties');
    }
};
