<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->foreignId('acordeon_id')
                  ->nullable()
                  ->after('menu_item_id')
                  ->constrained('acordeones')
                  ->onDelete('set null');
            $table->unsignedSmallInteger('year')->nullable()->after('acordeon_id');
            $table->unsignedTinyInteger('month')->nullable()->after('year');   // 1-12
            $table->unsignedTinyInteger('quarter')->nullable()->after('month'); // 1-4
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['acordeon_id']);
            $table->dropColumn(['acordeon_id', 'year', 'month', 'quarter']);
        });
    }
};