<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('gardens')) {
            Schema::table('gardens', function (Blueprint $table) {
                if (! Schema::hasColumn('gardens', 'latitude')) {
                    $table->decimal('latitude', 10, 7)->nullable()->after('state');
                }
                if (! Schema::hasColumn('gardens', 'longitude')) {
                    $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
                }
            });
        }
    }

    public function down()
    {
        if (! Schema::hasTable('gardens')) return;
        Schema::table('gardens', function (Blueprint $table) {
            if (Schema::hasColumn('gardens', 'longitude')) $table->dropColumn('longitude');
            if (Schema::hasColumn('gardens', 'latitude')) $table->dropColumn('latitude');
        });
    }
};
