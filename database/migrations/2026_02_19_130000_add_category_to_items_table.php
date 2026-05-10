<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('items', 'category')) {
            Schema::table('items', function (Blueprint $table) {
                $table->string('category')->nullable()->after('description');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('items', 'category')) {
            Schema::table('items', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};
