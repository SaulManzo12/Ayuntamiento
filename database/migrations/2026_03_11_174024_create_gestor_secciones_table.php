<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('gestor_secciones', function (Blueprint $table) {
            $table->id();
            //Si se borra el usuario, se borra sus secciones
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            //Si se borra la seccion, se borra la asignación
            $table->foreignId('menu_item_id')->constrained('menu_items')->onDelete('cascade');
            $table->timestamps();

            // Un gestor no puede tener la misma sección dos veces
            $table->unique(['user_id', 'menu_item_id']);
        });
    }

 
    public function down(): void
    {
        Schema::dropIfExists('gestor_secciones');
    }
};
