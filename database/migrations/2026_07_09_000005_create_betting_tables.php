<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the betting tables: bets, bet_slips, bet_slip_items, booking_codes.
 * These are the core wagering tables that existed with no migration.
 *
 * Depends on: users, match_games (migration 000004)
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Bets ───────────────────────────────────────────────────────────
        if (! Schema::hasTable('bets')) {
            Schema::create('bets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('match_game_id')->nullable();
                $table->string('bet_type', 30)->nullable();       // 'home'|'draw'|'away'|'over'|'under'
                $table->decimal('odds', 10, 2);
                $table->decimal('amount', 15, 2);
                $table->decimal('possible_win', 15, 2);
                $table->string('result', 20)->nullable();         // 'win'|'lose'|'void'|'push'
                $table->string('status', 20)->default('pending'); // pending|settled|cancelled
                $table->string('currency', 3)->default('NGN');
                $table->timestamps();

                $table->foreign('match_game_id')
                    ->references('id')->on('match_games')
                    ->nullOnDelete();

                $table->index(['user_id', 'status']);
                $table->index('match_game_id');
            });
        }

        // ── Bet Slips (accumulators/parlays) ──────────────────────────────
        if (! Schema::hasTable('bet_slips')) {
            Schema::create('bet_slips', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('slip_reference', 60)->unique();
                $table->decimal('total_odds', 10, 2)->default(1.00);
                $table->decimal('total_stake', 15, 2)->default(0);
                $table->decimal('potential_win', 15, 2)->default(0);
                $table->string('type', 20)->default('single');    // single|accumulator|system
                $table->string('status', 20)->default('pending'); // pending|settled|cancelled|cashed_out
                $table->boolean('is_cashed_out')->default(false);
                $table->decimal('cashed_out_amount', 15, 2)->nullable();
                $table->string('currency', 3)->default('NGN');
                $table->timestamps();

                $table->index(['user_id', 'status']);
            });
        }

        // ── Bet Slip Items ─────────────────────────────────────────────────
        if (! Schema::hasTable('bet_slip_items')) {
            Schema::create('bet_slip_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('bet_slip_id')->constrained()->cascadeOnDelete();
                $table->foreignId('bet_id')->constrained()->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['bet_slip_id', 'bet_id']);
            });
        }

        // ── Booking Codes (shared bet slips) ──────────────────────────────
        if (! Schema::hasTable('booking_codes')) {
            Schema::create('booking_codes', function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique();
                $table->json('selections');  // Array of match selections + odds
                $table->timestamps();

                $table->index('code');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_codes');
        Schema::dropIfExists('bet_slip_items');
        Schema::dropIfExists('bet_slips');
        Schema::dropIfExists('bets');
    }
};
