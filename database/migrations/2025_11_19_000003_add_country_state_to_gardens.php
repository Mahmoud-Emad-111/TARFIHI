<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('gardens', function (Blueprint $table) {
            if (!Schema::hasColumn('gardens', 'country')) {
                $table->string('country')->nullable()->after('address_en');
            }
            if (!Schema::hasColumn('gardens', 'state')) {
                $table->string('state')->nullable()->after('country');
            }
        });
    }

    public function down()
    {
        Schema::table('gardens', function (Blueprint $table) {
            if (Schema::hasColumn('gardens', 'state')) {
                $table->dropColumn('state');
            }
            if (Schema::hasColumn('gardens', 'country')) {
                $table->dropColumn('country');
            }
        });
    }
};
