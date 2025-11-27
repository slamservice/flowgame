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
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('opponent_id')->nullable()->constrained()->nullOnDelete();
            $table->string('opponent_name')->nullable();
            $table->foreignId('referee_id')->nullable()->constrained()->nullOnDelete();
            $table->string('referee_name')->nullable();
            $table->boolean('is_home')->default(true);
            $table->date('game_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('jersey_color')->default('Rosso');
            $table->string('attack_direction')->default('front'); // front = davanti panchina, away = lontano
            $table->integer('score_us')->default(0);
            $table->integer('score_them')->default(0);
            $table->integer('current_quarter')->default(0);
            $table->boolean('quarter_active')->default(false);
            $table->string('status')->default('prepared'); // prepared, in_progress, finished
            $table->integer('referee_rating')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
