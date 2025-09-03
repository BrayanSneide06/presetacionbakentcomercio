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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock');
            $table->string('image')->nullable();
            
            // Relación con categoría
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            // Relación con tienda
            $table->foreignId('store_id')->constrained()->onDelete('cascade');

            // Relación con usuario que creó el producto
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Otros campos
            $table->boolean('offer')->default(false);
            $table->decimal('average_rating', 2, 1)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

