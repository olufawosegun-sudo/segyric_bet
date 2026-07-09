<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates sportsbook API tables: sportsbook_matches, sportsbook_odds_history,
 * sportsbook_api_logs, sportsbook_user_selections.
 *
 * These tables had live data (5 API log rows) with no migration file.
 * sportsbook_odds_history.event_id → sportsbook_matches.event_id FK existed.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Sportsbook Matches ─────────────────────────────────────────────
        if (! Schema::hasTable('sportsbook_matches')) {
            Schema::create('sportsbook_matches', function (Blueprint $table) {
                $table->id();
                $table->string('event_id', 80)->unique();  // Provider's event ID
                $table->string('sport_key', 80);
                $table->string('sport_title');
                $table->string('home_team');
                $table->string('away_team');
                $table->timestamp('commence_time')->nullable();
                $table->unsignedTinyInteger('home_score')->nullable();
                $table->unsignedTinyInteger('away_score')->nullable();
                $table->boolean('is_live')->default(false);
                $table->boolean('completed')->default(false);
                $table->timestamps();

                $table->index('sport_key');
                $table->index('is_live');
                $table->index('completed');
                $table->index('commence_time');
            });
        }

        // ── Sportsbook Odds History ────────────────────────────────────────
        if (! Schema::hasTable('sportsbook_odds_history')) {
            Schema::create('sportsbook_odds_history', function (Blueprint $table) {
                $table->id();
                $table->string('event_id', 80);  // FK to sportsbook_matches.event_id
                $table->string('bookmaker_key', 60);
                $table->string('bookmaker_title');
                $table->string('market_key', 60)->default('h2h'); // h2h|spreads|totals
                $table->decimal('home_odds', 8, 3)->nullable();
                $table->decimal('draw_odds', 8, 3)->nullable();
                $table->decimal('away_odds', 8, 3)->nullable();
                $table->timestamp('last_update')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->foreign('event_id')
                    ->references('event_id')->on('sportsbook_matches')
                    ->cascadeOnDelete();

                $table->index(['event_id', 'bookmaker_key']);
                $table->index('last_update');
            });
        }

        // ── Sportsbook API Logs ────────────────────────────────────────────
        if (! Schema::hasTable('sportsbook_api_logs')) {
            Schema::create('sportsbook_api_logs', function (Blueprint $table) {
                $table->id();
                $table->string('endpoint');
                $table->unsignedSmallInteger('status_code')->nullable();
                $table->unsignedInteger('credits_used')->nullable();
                $table->unsignedInteger('credits_remaining')->nullable();
                $table->unsignedInteger('response_time_ms')->nullable();
                $table->text('error_message')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index('created_at');
                $table->index('status_code');
            });
        }

        // ── Sportsbook User Selections ─────────────────────────────────────
        if (! Schema::hasTable('sportsbook_user_selections')) {
            Schema::create('sportsbook_user_selections', function (Blueprint $table) {
                $table->id();
                $table->string('session_id', 40)->nullable();  // User's session for anonymous selection
                $table->string('event_id', 80);
                $table->string('home_team');
                $table->string('away_team');
                $table->string('selection', 20);  // 'home'|'draw'|'away'
                $table->decimal('odds', 8, 2);
                $table->timestamp('created_at')->useCurrent();

                $table->index('session_id');
                $table->index('event_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sportsbook_user_selections');
        Schema::dropIfExists('sportsbook_api_logs');
        Schema::dropIfExists('sportsbook_odds_history');
        Schema::dropIfExists('sportsbook_matches');
    }
};
