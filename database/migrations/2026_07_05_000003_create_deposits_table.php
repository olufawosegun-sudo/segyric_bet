<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Handle legacy deposits table
        if (Schema::hasTable('deposits') && !Schema::hasColumn('deposits', 'idempotency_key')) {
            // Drop foreign keys from legacy table before renaming
            Schema::table('deposits', function (Blueprint $table) {
                // Attempt to drop FK — may or may not exist
                try {
                    $table->dropForeign(['user_id']);
                } catch (\Throwable) {}
            });
            Schema::rename('deposits', 'deposits_legacy');
        }

        if (!Schema::hasTable('deposits')) {
            Schema::create('deposits', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('wallet_id');
                $table->unsignedBigInteger('payment_method_id')->nullable();
                $table->string('reference', 60)->unique();
                $table->bigInteger('amount_minor');
                $table->string('currency', 3);
                $table->bigInteger('fee_minor')->default(0);
                $table->bigInteger('bonus_minor')->default(0);
                $table->string('status', 20)->default('created');
                $table->string('provider', 30);
                $table->string('provider_reference')->nullable();
                $table->string('idempotency_key', 60)->unique();
                $table->string('promo_code', 30)->nullable();
                $table->text('requires_action_url')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                $table->foreign('wallet_id')->references('id')->on('wallets')->cascadeOnDelete();
                $table->foreign('payment_method_id')->references('id')->on('payment_methods')->nullOnDelete();

                $table->index(['user_id', 'status']);
                $table->index(['provider_reference']);
                $table->index(['status', 'expires_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('deposits');

        if (Schema::hasTable('deposits_legacy')) {
            Schema::rename('deposits_legacy', 'deposits');
        }
    }
};
