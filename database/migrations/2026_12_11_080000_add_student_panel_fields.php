<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->json('notification_preferences')->nullable();
        });

        Schema::table('enquiries', function (Blueprint $table): void {
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            $table->date('preferred_day')->nullable();
            $table->time('preferred_time')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table): void {
            $table->dropColumn(['duration_minutes', 'preferred_day', 'preferred_time']);
        });
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('notification_preferences');
        });
    }
};
