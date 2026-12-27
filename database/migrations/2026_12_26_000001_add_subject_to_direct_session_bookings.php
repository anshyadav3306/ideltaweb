<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->foreignId('subject_id')->nullable()->after('student_id')->constrained()->nullOnDelete();
            $table->foreignId('class_level_id')->nullable()->after('subject_id')->constrained()->nullOnDelete();
            $table->text('invitation_message')->nullable()->after('meeting_link');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('class_level_id');
            $table->dropConstrainedForeignId('subject_id');
            $table->dropColumn('invitation_message');
        });
    }
};
