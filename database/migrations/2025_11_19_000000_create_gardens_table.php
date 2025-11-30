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
        if (! Schema::hasTable('gardens')) {
            Schema::create('gardens', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('title_en')->nullable();
                $table->string('title_ar')->nullable();
                $table->string('address_en')->nullable();
                $table->string('address_ar')->nullable();
                $table->text('description_en')->nullable();
                $table->text('description_ar')->nullable();
                $table->unsignedBigInteger('city_id')->nullable();
                $table->unsignedBigInteger('area_id')->nullable();
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->decimal('park_area', 10, 2)->nullable();
                $table->date('foundation_date')->nullable();
                $table->integer('order')->nullable();
                $table->integer('active')->default(1);
                $table->integer('special')->default(0);
                $table->integer('views')->default(0);
                $table->string('country')->nullable();
                $table->string('state')->nullable();
                $table->decimal('ticket_price', 10, 2)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('gardens', function (Blueprint $table) {
            if (! Schema::hasColumn('gardens', 'title_en')) $table->string('title_en')->nullable();
            if (! Schema::hasColumn('gardens', 'title_ar')) $table->string('title_ar')->nullable();
            if (! Schema::hasColumn('gardens', 'address_en')) $table->string('address_en')->nullable();
            if (! Schema::hasColumn('gardens', 'address_ar')) $table->string('address_ar')->nullable();
            if (! Schema::hasColumn('gardens', 'description_en')) $table->text('description_en')->nullable();
            if (! Schema::hasColumn('gardens', 'description_ar')) $table->text('description_ar')->nullable();
            if (! Schema::hasColumn('gardens', 'city_id')) $table->unsignedBigInteger('city_id')->nullable();
            if (! Schema::hasColumn('gardens', 'area_id')) $table->unsignedBigInteger('area_id')->nullable();
            if (! Schema::hasColumn('gardens', 'owner_id')) $table->unsignedBigInteger('owner_id')->nullable();
            if (! Schema::hasColumn('gardens', 'park_area')) $table->decimal('park_area', 10, 2)->nullable();
            if (! Schema::hasColumn('gardens', 'foundation_date')) $table->date('foundation_date')->nullable();
            if (! Schema::hasColumn('gardens', 'order')) $table->integer('order')->nullable();
            if (! Schema::hasColumn('gardens', 'active')) $table->integer('active')->default(1);
            if (! Schema::hasColumn('gardens', 'views')) $table->integer('views')->default(0);
            if (! Schema::hasColumn('gardens', 'country')) $table->string('country')->nullable();
            if (! Schema::hasColumn('gardens', 'state')) $table->string('state')->nullable();
            if (! Schema::hasColumn('gardens', 'ticket_price')) $table->decimal('ticket_price', 10, 2)->nullable();
            if (! Schema::hasColumn('gardens', 'created_by')) $table->unsignedBigInteger('created_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (! Schema::hasTable('gardens')) {
            return;
        }

        Schema::table('gardens', function (Blueprint $table) {
            if (Schema::hasColumn('gardens', 'title_en')) $table->dropColumn('title_en');
            if (Schema::hasColumn('gardens', 'title_ar')) $table->dropColumn('title_ar');
            if (Schema::hasColumn('gardens', 'address_en')) $table->dropColumn('address_en');
            if (Schema::hasColumn('gardens', 'address_ar')) $table->dropColumn('address_ar');
            if (Schema::hasColumn('gardens', 'description_en')) $table->dropColumn('description_en');
            if (Schema::hasColumn('gardens', 'description_ar')) $table->dropColumn('description_ar');
            if (Schema::hasColumn('gardens', 'city_id')) $table->dropColumn('city_id');
            if (Schema::hasColumn('gardens', 'area_id')) $table->dropColumn('area_id');
            if (Schema::hasColumn('gardens', 'owner_id')) $table->dropColumn('owner_id');
            if (Schema::hasColumn('gardens', 'park_area')) $table->dropColumn('park_area');
            if (Schema::hasColumn('gardens', 'foundation_date')) $table->dropColumn('foundation_date');
            if (Schema::hasColumn('gardens', 'order')) $table->dropColumn('order');
            if (Schema::hasColumn('gardens', 'active')) $table->dropColumn('active');
            if (Schema::hasColumn('gardens', 'views')) $table->dropColumn('views');
            if (Schema::hasColumn('gardens', 'country')) $table->dropColumn('country');
            if (Schema::hasColumn('gardens', 'state')) $table->dropColumn('state');
            if (Schema::hasColumn('gardens', 'ticket_price')) $table->dropColumn('ticket_price');
            if (Schema::hasColumn('gardens', 'created_by')) $table->dropColumn('created_by');
        });
    }
};
