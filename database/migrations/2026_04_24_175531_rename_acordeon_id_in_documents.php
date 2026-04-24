<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
        $table->dropForeign(['acordeon_id']); // quitar FK
        $table->renameColumn('acordeon_id', 'accordion_id'); // renombrar
      });

      Schema::table('documents', function (Blueprint $table) {
        $table->foreign('accordion_id')
              ->references('id')
              ->on('accordions')
              ->nullOnDelete();
      });
    }

    
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
        $table->dropForeign(['accordion_id']);
        $table->renameColumn('accordion_id', 'acordeon_id');
      });

    Schema::table('documents', function (Blueprint $table) {
        $table->foreign('acordeon_id')
              ->references('id')
              ->on('acordeones')
              ->nullOnDelete();
      });
    }
};
