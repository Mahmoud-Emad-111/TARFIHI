<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'latitude')) {
                    $table->decimal('latitude', 10, 7)->nullable()->after('remember_token');
                }
                if (! Schema::hasColumn('users', 'longitude')) {
                    $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
                }
            });
        }
    }

    public function down()
    {
        if (! Schema::hasTable('users')) return;
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'longitude')) $table->dropColumn('longitude');
            if (Schema::hasColumn('users', 'latitude')) $table->dropColumn('latitude');
        });
    }
};
