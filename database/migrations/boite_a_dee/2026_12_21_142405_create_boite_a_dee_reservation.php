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
        Schema::connection('pgsql')->create('reservation', function (Blueprint $table) {
            $table->id('id_reservation');
            $table->date('reservation_date');
            $table->time('time_slot_start_at')->nullable();
            $table->time('time_slot_end_at')->nullable();
            $table->string('participants',200)->nullable();
            $table->string('status',50);
            $table->timestamp('created_at')->useCurrent();
            $table->foreignId('id_tables')->constrained('tables','id_tables')->onDelete('restrict');
            $table->foreignId('id_users')->constrained('users','id_users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('pgsql')->dropIfExists('reservation');
    }
};
