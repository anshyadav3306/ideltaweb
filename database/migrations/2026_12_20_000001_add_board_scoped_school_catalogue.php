<?php

use App\Support\SchoolSubjectCatalogue;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('subject_class', fn (Blueprint $table) => $table->foreignId('board_id')->nullable()->constrained('boards')->nullOnDelete());
        Schema::table('tutor_subjects', fn (Blueprint $table) => $table->foreignId('stream_id')->nullable()->constrained('streams')->nullOnDelete());
        Schema::table('enquiries', function (Blueprint $table) {
            $table->foreignId('board_id')->nullable()->constrained('boards')->nullOnDelete();
            $table->foreignId('stream_id')->nullable()->constrained('streams')->nullOnDelete();
        });
        Schema::table('student_profiles', fn (Blueprint $table) => $table->foreignId('stream_id')->nullable()->constrained('streams')->nullOnDelete());

        SchoolSubjectCatalogue::sync();
    }

    public function down(): void
    {
        DB::table('subject_class')->whereNotNull('board_id')->delete();
        Schema::table('student_profiles', fn (Blueprint $table) => $table->dropConstrainedForeignId('stream_id'));
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('stream_id');
            $table->dropConstrainedForeignId('board_id');
        });
        Schema::table('tutor_subjects', fn (Blueprint $table) => $table->dropConstrainedForeignId('stream_id'));
        Schema::table('subject_class', fn (Blueprint $table) => $table->dropConstrainedForeignId('board_id'));
    }
};
