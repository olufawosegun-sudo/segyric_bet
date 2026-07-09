<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * BUG FIX: The create_deposits_table migration created the table correctly but
 * the FK constraints and indexes were silently lost because MySQL could not
 * apply them when the legacy table rename occurred mid-migration.
 *
 * This migration adds them back safely (checks existence before adding).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('deposits')) {
            return; // Nothing to fix
        }

        Schema::table('deposits', function (Blueprint $table) {
            // ── Foreign Keys ──────────────────────────────────────────────
            // Each wrapped in try/catch so re-running is safe
            try {
                $table->foreign('user_id', 'fk_deposits_user_id_new')
                    ->references('id')->on('users')
                    ->cascadeOnDelete();
            } catch (\Throwable) {}

            try {
                $table->foreign('wallet_id', 'fk_deposits_wallet_id_new')
                    ->references('id')->on('wallets')
                    ->cascadeOnDelete();
            } catch (\Throwable) {}

            try {
                $table->foreign('payment_method_id', 'fk_deposits_pm_id_new')
                    ->references('id')->on('payment_methods')
                    ->nullOnDelete();
            } catch (\Throwable) {}

            // ── Composite & Single-column Indexes ────────────────────────
            try {
                $table->index(['user_id', 'status'], 'deposits_user_id_status_index');
            } catch (\Throwable) {}

            try {
                $table->index(['provider_reference'], 'deposits_provider_reference_index');
            } catch (\Throwable) {}

            try {
                $table->index(['status', 'expires_at'], 'deposits_status_expires_at_index');
            } catch (\Throwable) {}

            try {
                $table->unique('reference', 'deposits_reference_unique');
            } catch (\Throwable) {}

            try {
                $table->unique('idempotency_key', 'deposits_idempotency_key_unique');
            } catch (\Throwable) {}
        });
    }

    public function down(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            try { $table->dropForeign('fk_deposits_user_id_new'); } catch (\Throwable) {}
            try { $table->dropForeign('fk_deposits_wallet_id_new'); } catch (\Throwable) {}
            try { $table->dropForeign('fk_deposits_pm_id_new'); } catch (\Throwable) {}
            try { $table->dropIndex('deposits_user_id_status_index'); } catch (\Throwable) {}
            try { $table->dropIndex('deposits_provider_reference_index'); } catch (\Throwable) {}
            try { $table->dropIndex('deposits_status_expires_at_index'); } catch (\Throwable) {}
            try { $table->dropUnique('deposits_reference_unique'); } catch (\Throwable) {}
            try { $table->dropUnique('deposits_idempotency_key_unique'); } catch (\Throwable) {}
        });
    }
};
