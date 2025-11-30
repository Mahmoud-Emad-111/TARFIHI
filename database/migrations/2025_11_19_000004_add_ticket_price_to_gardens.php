<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('gardens', 'ticket_price')) {
            Schema::table('gardens', function (Blueprint $table) {
                $table->decimal('ticket_price', 10, 2)->nullable()->after('state');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('gardens', 'ticket_price')) {
            Schema::table('gardens', function (Blueprint $table) {
                $table->dropColumn('ticket_price');
            });
        }
    }
};
