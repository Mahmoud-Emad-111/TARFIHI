<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('garden_reservations')) {
            Schema::create('garden_reservations', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('garden_id')->index();
                $table->integer('tickets_count')->default(0);
                $table->integer('adults')->default(0);
                $table->integer('children')->default(0);
                $table->date('visit_date');
                $table->time('visit_time')->nullable();
                $table->decimal('total_price', 10, 2)->default(0);
                $table->string('status')->default('pending'); // pending, confirmed, cancelled
                $table->text('note')->nullable();
                $table->string('guest_name')->nullable();
                $table->string('guest_phone')->nullable();
                $table->string('guest_email')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('garden_reservations')) {
            Schema::dropIfExists('garden_reservations');
        }
    }
};
