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
        Schema::create('game_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('game_player_id')->nullable()->constrained()->cascadeOnDelete();
            $table->integer('quarter')->default(1);
            $table->string('event_type'); // shot_made, shot_miss, rebound_off, rebound_def, foul, sub_in, sub_out, quarter_start, quarter_end, opponent_score
            $table->integer('shot_type')->nullable(); // 1=FT, 2=2pt, 3=3pt
            $table->integer('zone')->nullable(); // 1-13 zone del campo
            $table->integer('points')->nullable(); // punti segnati (anche avversari)
            $table->string('game_time')->nullable(); // tempo tabellone (es. "3:45")
            $table->string('clock_time')->nullable(); // orario reale (es. "21:30")
            $table->json('extra_data')->nullable(); // dati extra (es. giocatori coinvolti nel cambio)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_events');
    }
};
