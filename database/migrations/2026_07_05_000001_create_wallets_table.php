<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table already exists from legacy system — add missing columns
        if (Schema::hasTable('wallets')) {
            Schema::table('wallets', function (Blueprint $table) {
                if (!Schema::hasColumn('wallets', 'locked_at')) {
                    $table->timestamp('locked_at')->nullable()->after('currency');
                }
                // Ensure balance columns are bigInteger (they may already be)
            });
            return;
        }

        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->bigInteger('balance')->default(0);
            $table->bigInteger('bonus_balance')->default(0);
            $table->string('currency', 3)->default('NGN');
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();

            $table->index('currency');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('wallets', 'locked_at')) {
            Schema::table('wallets', function (Blueprint $table) {
                $table->dropColumn('locked_at');
            });
        }
    }
};
