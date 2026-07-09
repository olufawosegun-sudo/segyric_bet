<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * BUG FIX: Remove migration-artifact tables left behind by the legacy rename dance.
 * deposits_legacy and withdrawals_legacy are empty ghosts with active FK constraints
 * that pollute the schema and confuse fresh-install attempts.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Only drop if genuinely empty — safety guard
        if (Schema::hasTable('deposits_legacy')) {
            $count = \Illuminate\Support\Facades\DB::table('deposits_legacy')->count();
            if ($count === 0) {
                // Drop FK first (MySQL requires this before DROP TABLE)
                try {
                    Schema::table('deposits_legacy', function ($table) {
                        $table->dropForeign(['user_id']);
                    });
                } catch (\Throwable $e) {}
                Schema::dropIfExists('deposits_legacy');
            }
        }

        if (Schema::hasTable('withdrawals_legacy')) {
            $count = \Illuminate\Support\Facades\DB::table('withdrawals_legacy')->count();
            if ($count === 0) {
                try {
                    Schema::table('withdrawals_legacy', function ($table) {
                        $table->dropForeign(['user_id']);
                    });
                } catch (\Throwable $e) {}
                Schema::dropIfExists('withdrawals_legacy');
            }
        }
    }

    public function down(): void
    {
        // Legacy tables are intentionally not recreated on rollback.
        // They were empty artifacts with no business data.
    }
};
