<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            //Llave foranea la columna "subido por" que puede estar en null si el usuario es eliminado
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null')->after('menu_item_id');
        });
    }


    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['uploaded_by']);
            $table->dropColumn('uploaded_by');
        });
    }
};
