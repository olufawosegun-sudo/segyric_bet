<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payment_audits')) return;

        // Append-only audit trail. No UPDATE, no DELETE.
        Schema::create('payment_audits', function (Blueprint $table) {
            $table->id();
            $table->string('auditable_type', 30);      // 'deposit' or 'withdrawal'
            $table->unsignedBigInteger('auditable_id');
            $table->string('event', 50);                // e.g. 'status_changed', 'created', 'webhook_received'
            $table->string('old_status', 20)->nullable();
            $table->string('new_status', 20)->nullable();
            $table->json('provider_payload')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->unsignedBigInteger('actor_id')->nullable(); // user or system
            $table->timestamp('created_at')->useCurrent();

            // NO updated_at — this table is append-only
            // NO foreign keys — we never delete audits even if source is removed

            $table->index(['auditable_type', 'auditable_id']);
            $table->index('created_at');
            $table->index('actor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_audits');
    }
};
