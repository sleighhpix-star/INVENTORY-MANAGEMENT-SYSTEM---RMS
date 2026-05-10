<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (!Schema::hasColumn('items', 'borrowed_at') || !Schema::hasColumn('items', 'returned_at')) {
            Schema::table('items', function (Blueprint $table) {
                if (!Schema::hasColumn('items', 'borrowed_at')) {
                    $table->timestamp('borrowed_at')->nullable()->after('remarks');
                }
                if (!Schema::hasColumn('items', 'returned_at')) {
                    $table->timestamp('returned_at')->nullable()->after('borrowed_at');
                }
            });
        }
    }

    public function down()
    {
        Schema::table('items', function (Blueprint $table) {
            if (Schema::hasColumn('items', 'returned_at')) {
                $table->dropColumn('returned_at');
            }
            if (Schema::hasColumn('items', 'borrowed_at')) {
                $table->dropColumn('borrowed_at');
            }
        });
    }
};
