<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates user activity tables: login_histories, notifications, game_favorites, game_histories.
 * These tables had live data (2 login rows, 2 notification rows) with no migration.
 *
 * Depends on: users
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Login Histories ────────────────────────────────────────────────
        if (! Schema::hasTable('login_histories')) {
            Schema::create('login_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('device', 50)->nullable();     // desktop|mobile|tablet
                $table->string('location', 100)->nullable();  // geo-derived
                $table->string('status', 20)->default('success'); // success|failed|suspicious
                $table->timestamps();

                $table->index(['user_id', 'created_at']);
                $table->index('status');
            });
        }

        // ── Notifications ──────────────────────────────────────────────────
        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('message');
                $table->string('type', 30)->default('info'); // info|success|warning|danger|promo
                $table->boolean('is_read')->default(false);
                $table->timestamps();

                $table->index(['user_id', 'is_read']);
                $table->index('type');
            });
        }

        // ── Game Favorites ─────────────────────────────────────────────────
        if (! Schema::hasTable('game_favorites')) {
            Schema::create('game_favorites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('game_type', 30); // casino|virtual|aviator|sportsbook
                $table->unsignedBigInteger('game_id')->nullable();
                $table->string('game_slug')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'game_type', 'game_slug']);
                $table->index('game_type');
            });
        }

        // ── Game Histories ─────────────────────────────────────────────────
        if (! Schema::hasTable('game_histories')) {
            Schema::create('game_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('game_name');
                $table->string('game_slug')->nullable();
                $table->decimal('bet_amount', 15, 2)->default(0);
                $table->decimal('cashout_multiplier', 8, 2)->nullable();
                $table->decimal('win_amount', 15, 2)->default(0);
                $table->string('status', 20)->default('completed'); // pending|completed|cancelled
                $table->string('currency', 3)->default('NGN');
                $table->timestamps();

                $table->index(['user_id', 'created_at']);
                $table->index('game_slug');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('game_histories');
        Schema::dropIfExists('game_favorites');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('login_histories');
    }
};
