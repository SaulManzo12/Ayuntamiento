<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table){
            //Primero borra las columnas q no necesito con dropcolumn
            $table->dropColumn(['name', 'email', 'email_verified_at', 'remember_token']);
            //Luego agrega las columnas que si 
            $table->string('username')->unique()->after('id');
            $table->foreignId('role_id')->constrained('roles')->after('username');
            $table->boolean('active')->default(true)->after('role_id');
        });
    }


    public function down(): void
    {
         Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role_id', 'active']);
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
        });
    }
};
