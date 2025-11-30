<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('gardens')) {
            return;
        }

        Schema::table('gardens', function (Blueprint $table) {
            if (! Schema::hasColumn('gardens', 'image')) {
                $table->string('image')->nullable()->after('ticket_price');
            }
        });
    }

    public function down()
    {
        if (! Schema::hasTable('gardens')) {
            return;
        }

        Schema::table('gardens', function (Blueprint $table) {
            if (Schema::hasColumn('gardens', 'image')) {
                $table->dropColumn('image');
            }
        });
    }
};
