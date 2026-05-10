<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('item_units', function (Blueprint $table) {
        $table->id();
        $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
        $table->string('unit_label')->nullable();   // "Unit 1", "Unit 2", etc.
        $table->string('condition')->nullable();
        $table->string('location')->nullable();
        $table->string('office')->nullable();
        $table->text('remarks')->nullable();
        $table->date('borrowed_at')->nullable();
        $table->date('returned_at')->nullable();
        $table->boolean('archived')->default(0);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('item_units');
}
};