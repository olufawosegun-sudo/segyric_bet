<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('deposit_limits')) return;

        Schema::create('deposit_limits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->bigInteger('daily_limit_minor');
            $table->bigInteger('weekly_limit_minor');
            $table->bigInteger('monthly_limit_minor');
            $table->bigInteger('daily_used_minor')->default(0);
            $table->bigInteger('weekly_used_minor')->default(0);
            $table->bigInteger('monthly_used_minor')->default(0);
            $table->timestamp('resets_daily_at')->nullable();
            $table->timestamp('resets_weekly_at')->nullable();
            $table->timestamp('resets_monthly_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposit_limits');
    }
};
