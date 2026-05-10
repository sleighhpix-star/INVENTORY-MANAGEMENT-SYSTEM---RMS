<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // author already exists from previous migration — skip it
            if (!Schema::hasColumn('items', 'serial_number')) {
                $table->string('serial_number')->nullable()->after('author');
            }
            if (!Schema::hasColumn('items', 'model_number')) {
                $table->string('model_number')->nullable()->after('serial_number');
            }
            if (!Schema::hasColumn('items', 'bar_code_number')) {
                $table->string('bar_code_number')->nullable()->after('model_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['serial_number', 'model_number', 'bar_code_number']);
        });
    }
};