<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('withdrawals') && Schema::hasColumn('withdrawals', 'payment_method_id')) {
            // Drop the existing FK constraint first
            Schema::table('withdrawals', function (Blueprint $table) {
                try {
                    $table->dropForeign(['payment_method_id']);
                } catch (\Throwable) {}
            });

            // Make nullable
            Schema::table('withdrawals', function (Blueprint $table) {
                $table->unsignedBigInteger('payment_method_id')->nullable()->change();
            });

            // Re-add FK as nullable
            Schema::table('withdrawals', function (Blueprint $table) {
                $table->foreign('payment_method_id')
                    ->references('id')
                    ->on('payment_methods')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        // Reversal not needed — this is a data-safety fix
    }
};
