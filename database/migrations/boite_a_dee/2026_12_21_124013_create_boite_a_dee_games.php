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
        Schema::connection('pgsql')->create('games', function (Blueprint $table) {
            $table->id('id_games');
            $table->string('title',150);
            $table->string('description',500)->nullable();
            $table->string('image_url',2048)->nullable();
            $table->string('category',150);
            $table->integer('min_players');
            $table->integer('max_players')->nullable();
            $table->decimal('duration_min',6);
            $table->string('difficulty',150)->nullable();
            $table->string('status',50)->nullable();
            $table->string('rule_summary',500)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('pgsql')->dropIfExists('games');
    }
};
