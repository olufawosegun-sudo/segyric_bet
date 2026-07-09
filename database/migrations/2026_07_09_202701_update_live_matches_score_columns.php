<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('live_matches', function (Blueprint $table) {
            // Change from unsignedTinyInteger (max 255) to unsignedSmallInteger (max 65535)
            // to support cricket scores that can exceed 300
            $table->unsignedSmallInteger('home_score')->nullable()->change();
            $table->unsignedSmallInteger('away_score')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('live_matches', function (Blueprint $table) {
            $table->unsignedTinyInteger('home_score')->nullable()->change();
            $table->unsignedTinyInteger('away_score')->nullable()->change();
        });
    }
};
