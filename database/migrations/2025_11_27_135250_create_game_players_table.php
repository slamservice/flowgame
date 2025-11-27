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
        Schema::create('game_players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->integer('jersey_number');
            $table->boolean('is_starter')->default(false);
            $table->boolean('on_court')->default(false);
            // Stats
            $table->integer('fg2m')->default(0); // field goals 2pt made
            $table->integer('fg2a')->default(0); // field goals 2pt attempted
            $table->integer('fg3m')->default(0); // field goals 3pt made
            $table->integer('fg3a')->default(0); // field goals 3pt attempted
            $table->integer('ftm')->default(0);  // free throws made
            $table->integer('fta')->default(0);  // free throws attempted
            $table->integer('rebounds_off')->default(0);
            $table->integer('rebounds_def')->default(0);
            $table->integer('fouls')->default(0);
            $table->timestamps();

            $table->unique(['game_id', 'player_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_players');
    }
};
