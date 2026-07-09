<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * BUG FIX: The wallets table in the legacy system had balance columns as decimal(15,2) (major units).
 * The new payment architecture (DepositService, WithdrawalService, WalletService) was designed around bigInteger minor units (cents/kobo).
 * Because the table pre-existed, the migration skipped altering these columns, resulting in major unit values (e.g. 500.00) being mixed with minor unit math, causing a 100x desync/inflation bug.
 *
 * This migration:
 * 1. Safe-guards existing decimal data by converting them to minor units (multiplying by 100).
 * 2. Changes column types to bigInteger with default 0.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('wallets')) {
            // 1. Check if balance columns are already bigInteger or still decimal
            $columns = DB::select("SHOW COLUMNS FROM wallets WHERE Field IN ('balance', 'bonus_balance')");
            $needsConversion = false;
            foreach ($columns as $column) {
                if (str_contains(strtolower($column->Type), 'decimal')) {
                    $needsConversion = true;
                    break;
                }
            }

            if ($needsConversion) {
                // 2. Multiply all existing values by 100 before changing the column type
                DB::table('wallets')->update([
                    'balance' => DB::raw('balance * 100'),
                    'bonus_balance' => DB::raw('bonus_balance * 100'),
                ]);

                // 3. Alter columns to bigInteger
                Schema::table('wallets', function (Blueprint $table) {
                    $table->bigInteger('balance')->default(0)->change();
                    $table->bigInteger('bonus_balance')->default(0)->change();
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('wallets')) {
            // Reverse conversion: change back to decimal and divide by 100
            Schema::table('wallets', function (Blueprint $table) {
                $table->decimal('balance', 15, 2)->default(0.00)->change();
                $table->decimal('bonus_balance', 15, 2)->default(0.00)->change();
            });

            DB::table('wallets')->update([
                'balance' => DB::raw('balance / 100'),
                'bonus_balance' => DB::raw('bonus_balance / 100'),
            ]);
        }
    }
};
