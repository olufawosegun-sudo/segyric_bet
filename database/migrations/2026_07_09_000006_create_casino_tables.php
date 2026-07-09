<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates casino and virtual game tables: casino_games, virtual_games, aviator_rounds.
 * These tables existed with no migration file.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Casino Games catalog ───────────────────────────────────────────
        if (! Schema::hasTable('casino_games')) {
            Schema::create('casino_games', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('category', 50);        // slots|roulette|blackjack|baccarat|poker|live
                $table->text('description')->nullable();
                $table->string('icon')->nullable();
                $table->string('thumbnail')->nullable();
                $table->decimal('min_stake', 15, 2)->default(10);
                $table->decimal('max_stake', 15, 2)->default(100000);
                $table->decimal('rtp', 5, 2)->nullable();  // Return to player %
                $table->string('provider', 60)->nullable();
                $table->string('status', 20)->default('active');
                $table->boolean('is_active')->default(true);
                $table->boolean('is_featured')->default(false);
                $table->unsignedBigInteger('play_count')->default(0);
                $table->unsignedBigInteger('win_count')->default(0);
                $table->timestamps();

                $table->index('category');
                $table->index('is_active');
                $table->index('is_featured');
            });
        }

        // ── Virtual Games catalog ──────────────────────────────────────────
        if (! Schema::hasTable('virtual_games')) {
            Schema::create('virtual_games', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('category', 50);
                $table->text('description')->nullable();
                $table->string('icon')->nullable();
                $table->string('thumbnail')->nullable();
                $table->decimal('min_stake', 15, 2)->default(10);
                $table->decimal('max_stake', 15, 2)->default(100000);
                $table->decimal('rtp', 5, 2)->nullable();
                $table->string('provider', 60)->nullable();
                $table->string('status', 20)->default('active');
                $table->boolean('is_active')->default(true);
                $table->boolean('is_featured')->default(false);
                $table->unsignedBigInteger('play_count')->default(0);
                $table->unsignedBigInteger('win_count')->default(0);
                $table->timestamps();

                $table->index('category');
                $table->index('is_active');
            });
        }

        // ── Aviator Rounds ─────────────────────────────────────────────────
        if (! Schema::hasTable('aviator_rounds')) {
            Schema::create('aviator_rounds', function (Blueprint $table) {
                $table->id();
                $table->string('round_uuid', 36)->unique();   // UUID
                $table->decimal('crash_point', 8, 2);         // e.g. 1.45×
                $table->string('provably_fair_hash', 64);     // SHA-256 commitment hash
                $table->string('secret_seed', 128)->nullable();
                $table->string('status', 20)->default('pending'); // pending|in_progress|crashed
                $table->timestamps();

                $table->index('status');
                $table->index('created_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('aviator_rounds');
        Schema::dropIfExists('virtual_games');
        Schema::dropIfExists('casino_games');
    }
};
