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
        Schema::connection('pgsql')->create('game_reservation', function (Blueprint $table) {
            $table->foreignId('id_games')->constrained('games','id_games')->onDelete('cascade');
            $table->foreignId('id_reservation')->constrained('reservation','id_reservation')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('pgsql')->dropIfExists('game_reservation');
    }
};
