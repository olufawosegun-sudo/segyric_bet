<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30);                    // PaymentMethodType enum value
            $table->string('provider', 30);                // stripe, truelayer, etc.
            $table->string('token')->nullable();            // tokenized reference from provider
            $table->string('last_four', 4)->nullable();     // last 4 digits of card/account
            $table->string('brand', 30)->nullable();        // visa, mastercard, amex, verve
            $table->string('bank_name', 100)->nullable();
            $table->boolean('is_default')->default(false);
            $table->string('display_name', 100)->nullable(); // user-given nickname
            $table->timestamp('expires_at')->nullable();
            $table->json('metadata')->nullable();
            $table->string('region', 5)->nullable();        // ISO country code
            $table->string('disabled_reason')->nullable();  // why unavailable, shown to user
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'type']);
            $table->index(['user_id', 'is_default']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
