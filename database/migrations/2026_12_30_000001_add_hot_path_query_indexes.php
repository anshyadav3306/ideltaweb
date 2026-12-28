<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table): void {
            $table->index(['student_id', 'status', 'created_at'], 'enquiries_student_status_created_idx');
            $table->index(['tutor_profile_id', 'status', 'created_at'], 'enquiries_tutor_status_created_idx');
        });

        Schema::table('bookings', function (Blueprint $table): void {
            $table->index(['student_id', 'status', 'starts_at'], 'bookings_student_status_start_idx');
            $table->index(['tutor_profile_id', 'status', 'starts_at'], 'bookings_tutor_status_start_idx');
        });

        Schema::table('tutor_subjects', function (Blueprint $table): void {
            $table->index(['subject_id', 'class_level_id', 'board_id', 'stream_id'], 'tutor_subjects_catalogue_filter_idx');
            $table->index(['tutor_profile_id', 'subject_id', 'class_level_id', 'board_id', 'stream_id'], 'tutor_subjects_mentor_context_idx');
        });

        Schema::table('subject_class', function (Blueprint $table): void {
            $table->index(['class_level_id', 'board_id', 'stream_id', 'subject_id'], 'subject_class_context_idx');
        });
    }

    public function down(): void
    {
        Schema::table('subject_class', fn (Blueprint $table) => $table->dropIndex('subject_class_context_idx'));
        Schema::table('tutor_subjects', function (Blueprint $table): void {
            $table->dropIndex('tutor_subjects_catalogue_filter_idx');
            $table->dropIndex('tutor_subjects_mentor_context_idx');
        });
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropIndex('bookings_student_status_start_idx');
            $table->dropIndex('bookings_tutor_status_start_idx');
        });
        Schema::table('enquiries', function (Blueprint $table): void {
            $table->dropIndex('enquiries_student_status_created_idx');
            $table->dropIndex('enquiries_tutor_status_created_idx');
        });
    }
};
