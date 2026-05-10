<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('article');
            $table->string('description');
            $table->string('old_number')->nullable();
            $table->string('new_number')->nullable();
            $table->string('unit')->nullable();
            $table->decimal('value', 12, 2)->nullable();
            $table->integer('card')->nullable();
            $table->integer('physical')->nullable();
            $table->string('office')->nullable();
            $table->string('location')->nullable();
            $table->string('condition')->nullable();
            $table->text('remarks')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('archived')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
