<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Handle legacy withdrawals table
        if (Schema::hasTable('withdrawals') && !Schema::hasColumn('withdrawals', 'idempotency_key')) {
            try { Schema::table('withdrawals', fn (Blueprint $t) => $t->dropForeign(['user_id'])); } catch (\Throwable) {}
            Schema::rename('withdrawals', 'withdrawals_legacy');
        }

        if (!Schema::hasTable('withdrawals')) {
            Schema::create('withdrawals', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('wallet_id');
                $table->unsignedBigInteger('payment_method_id');
                $table->string('reference', 60)->unique();
                $table->bigInteger('amount_minor');
                $table->string('currency', 3);
                $table->bigInteger('fee_minor')->default(0);
                $table->string('status', 20)->default('created');
                $table->string('provider', 30);
                $table->string('provider_reference')->nullable();
                $table->string('idempotency_key', 60)->unique();
                $table->timestamp('estimated_arrival_at')->nullable();
                $table->timestamp('two_factor_verified_at')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                $table->foreign('wallet_id')->references('id')->on('wallets')->cascadeOnDelete();
                $table->foreign('payment_method_id')->references('id')->on('payment_methods')->restrictOnDelete();

                $table->index(['user_id', 'status']);
                $table->index(['provider_reference']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
        if (Schema::hasTable('withdrawals_legacy')) {
            Schema::rename('withdrawals_legacy', 'withdrawals');
        }
    }
};
