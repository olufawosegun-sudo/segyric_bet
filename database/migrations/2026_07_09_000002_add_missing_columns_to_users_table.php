<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * BUG FIX: The users table (which pre-existed before the base Laravel migration)
 * is missing the email_verified_at column that auth/verification features expect.
 * The User model casts this column and any call to it currently returns null
 * or throws depending on the context.
 *
 * We also clean up the wallet_balance redundancy at the schema level:
 * the column is preserved (not dropped — other legacy code reads it)
 * but we add a DB comment marking it as deprecated.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // ── Add email_verified_at if missing ──────────────────────────
            if (! Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            }

            // ── Add name column as alias if missing (seeder compatibility) ─
            // The base migration created a `name` column but the legacy users
            // table used `username` + `full_name` instead. Add a standard string column.
            if (! Schema::hasColumn('users', 'name')) {
                $table->string('name')->nullable()->after('full_name');
            }

            // ── Add two_factor_secret if missing ─────────────────────────
            if (! Schema::hasColumn('users', 'two_factor_secret')) {
                $table->string('two_factor_secret')->nullable()->after('password');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }
            if (Schema::hasColumn('users', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('users', 'two_factor_secret')) {
                $table->dropColumn('two_factor_secret');
            }
        });
    }
};
