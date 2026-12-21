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
        Schema::connection('pgsql')->create('role', function (Blueprint $table) {
            $table->id('id_role');
            $table->string('role_name',50);


        });
        Schema::connection('pgsql')->create('users', function (Blueprint $table) {
            $table->id('id_users');
            $table->string('first_name',100);
            $table->string('last_name',100)->nullable();
            $table->string('email',200)->unique();
            $table->string('password_hash',255);
            $table->foreignId('id_role')->default(1)->constrained('role','id_role')->onDelete('restrict');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('pgsql')->dropIfExists('users');
        Schema::connection('pgsql')->dropIfExists('role');
    }
};
