<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArchivedToItemsTable extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('items', 'archived')) {
            Schema::table('items', function (Blueprint $table) {
                $table->boolean('archived')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('items', 'archived')) {
            Schema::table('items', function (Blueprint $table) {
                $table->dropColumn('archived');
            });
        }
    }
}
