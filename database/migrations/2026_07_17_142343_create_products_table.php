<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('nom');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('marque');
            $table->decimal('prix', 8, 2);
            $table->integer('stock')->default(0);
            $table->string('image')->nullable();
            $table->string('notes_tete')->nullable();
            $table->string('notes_coeur')->nullable();
            $table->string('notes_fond')->nullable();
            $table->string('contenance')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};