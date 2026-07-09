<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates miscellaneous tables: settings, promotions, transactions.
 *
 * - settings: key-value store for app configuration
 * - promotions: bonus/promo catalog
 * - transactions: shadow ledger (legacy parallel to wallets — preserved for
 *   historical reads but new code should use the wallets+deposits system)
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Settings ───────────────────────────────────────────────────────
        if (! Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->string('group', 50)->nullable();       // payment|security|general|odds
                $table->text('description')->nullable();
                $table->timestamps();

                $table->index('group');
            });
        }

        // ── Promotions ─────────────────────────────────────────────────────
        if (! Schema::hasTable('promotions')) {
            Schema::create('promotions', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->string('type', 30)->default('deposit_bonus');
                    // deposit_bonus|free_bet|cashback|referral|welcome
                $table->decimal('bonus_percentage', 5, 2)->nullable();
                $table->decimal('max_bonus', 15, 2)->nullable();
                $table->decimal('min_deposit', 15, 2)->nullable();
                $table->string('promo_code', 30)->nullable()->unique();
                $table->timestamp('start_date')->nullable();
                $table->timestamp('end_date')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index('is_active');
                $table->index('type');
                $table->index('promo_code');
            });
        }

        // ── Transactions (legacy shadow ledger) ────────────────────────────
        // NOTE: This table exists as a legacy parallel to the wallets+deposits
        // system. New code should NOT write to this table. It is preserved for
        // historical reads only. Marked with a comment on every column.
        if (! Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('type', 20);                   // deposit|withdrawal|bet|win|refund
                $table->decimal('amount', 15, 2);
                $table->string('reference', 80)->nullable()->unique();
                $table->text('description')->nullable();
                $table->string('status', 20)->default('completed');
                $table->string('currency', 3)->default('NGN');
                $table->timestamps();

                $table->index(['user_id', 'type']);
                $table->index('status');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('settings');
    }
};
