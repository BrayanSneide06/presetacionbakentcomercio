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
        Schema::create('stores', function (Blueprint $table) {
             $table->id();
            $table->string('name');                  // Nombre de la tienda
            $table->text('description')->nullable(); // Descripción
            $table->string('phone')->nullable();     // Teléfono
            $table->string('address')->nullable();   // Dirección
            $table->string('logo')->nullable();      // Imagen/Logo
            $table->boolean('status')->default(true); // Activa o inactiva
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Dueño
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
