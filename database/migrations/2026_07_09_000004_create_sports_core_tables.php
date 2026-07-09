<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the sports data core tables: leagues, teams, match_games, live_matches.
 * These tables existed in the DB with live data but had no migration files.
 *
 * Uses `hasTable` guards so existing data is preserved on re-run.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Leagues ────────────────────────────────────────────────────────
        if (! Schema::hasTable('leagues')) {
            Schema::create('leagues', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('sport', 50);
                $table->string('logo')->nullable();
                $table->boolean('is_popular')->default(false);
                $table->timestamps();

                $table->index('sport');
                $table->index('is_popular');
            });
        }

        // ── Teams ──────────────────────────────────────────────────────────
        if (! Schema::hasTable('teams')) {
            Schema::create('teams', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('sport', 50);
                $table->string('logo')->nullable();
                $table->timestamps();

                $table->index('sport');
            });
        }

        // ── Match Games ────────────────────────────────────────────────────
        if (! Schema::hasTable('match_games')) {
            Schema::create('match_games', function (Blueprint $table) {
                $table->id();
                $table->string('api_match_id')->nullable()->unique();
                $table->string('home_team');
                $table->string('away_team');
                $table->string('league')->nullable();
                $table->string('sport', 50)->nullable();
                $table->timestamp('match_time')->nullable();
                $table->decimal('home_odds', 8, 2)->nullable();
                $table->decimal('draw_odds', 8, 2)->nullable();
                $table->decimal('away_odds', 8, 2)->nullable();
                // Use unsignedSmallInteger (max 65535) to support cricket scores that can exceed 300
                $table->unsignedSmallInteger('home_score')->nullable();
                $table->unsignedSmallInteger('away_score')->nullable();
                $table->string('result', 10)->nullable();  // 'home' | 'draw' | 'away'
                $table->string('status', 20)->default('upcoming'); // upcoming|live|completed|cancelled
                $table->timestamps();

                $table->index('status');
                $table->index('sport');
                $table->index('match_time');
            });
        }

        // ── Live Matches ───────────────────────────────────────────────────
        if (! Schema::hasTable('live_matches')) {
            Schema::create('live_matches', function (Blueprint $table) {
                $table->id();
                $table->string('api_match_id')->nullable()->unique();
                $table->string('sport_key', 80);
                $table->string('sport_title');
                $table->string('home_team');
                $table->string('away_team');
                $table->timestamp('commence_time')->nullable();
                // Use unsignedSmallInteger (max 65535) to support cricket scores that can exceed 300
                $table->unsignedSmallInteger('home_score')->nullable();
                $table->unsignedSmallInteger('away_score')->nullable();
                $table->decimal('odds_home', 8, 2)->nullable();
                $table->decimal('odds_draw', 8, 2)->nullable();
                $table->decimal('odds_away', 8, 2)->nullable();
                $table->string('status', 20)->default('upcoming'); // upcoming|live|completed
                $table->timestamps();

                $table->index('sport_key');
                $table->index('status');
                $table->index('commence_time');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('live_matches');
        Schema::dropIfExists('match_games');
        Schema::dropIfExists('teams');
        Schema::dropIfExists('leagues');
    }
};
