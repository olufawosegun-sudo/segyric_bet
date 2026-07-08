<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('idempotency_keys')) return;

        Schema::create('idempotency_keys', function (Blueprint $table) {
            $table->id();
            $table->string('key', 60)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('request_path');
            $table->string('request_hash', 64);        // SHA-256 of request body
            $table->unsignedSmallInteger('response_code')->nullable();
            $table->json('response_body')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('expires_at')->nullable();

            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('idempotency_keys');
    }
};
