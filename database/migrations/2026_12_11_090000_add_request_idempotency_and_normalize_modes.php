<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table): void {
            $table->uuid('submission_token')->nullable();
            $table->unique(['student_id', 'submission_token'], 'enquiries_student_submission_unique');
        });

        $legacyModes = ['tutor_arranged', 'both', 'video', 'audio', 'chat', 'video_call', 'audio_call'];
        DB::table('enquiries')->whereIn('preferred_mode', $legacyModes)
            ->update(['preferred_mode' => 'online']);
        DB::table('bookings')->whereIn('mode', $legacyModes)->update(['mode' => 'online']);

        DB::table('tutor_profiles')->whereNotNull('modes')->orderBy('id')->chunkById(100, function ($profiles): void {
            foreach ($profiles as $profile) {
                $modes = json_decode($profile->modes, true);
                if (! is_array($modes)) continue;

                $normalized = [];
                foreach ($modes as $mode) {
                    $mode = strtolower(trim((string) $mode));
                    if (in_array($mode, ['home', 'home tuition'], true)) $normalized[] = 'home';
                    if (in_array($mode, ['online', 'online classes'], true)) $normalized[] = 'online';
                    if (in_array($mode, ['both', 'home & online', 'home and online'], true)) $normalized = ['home', 'online'];
                }

                DB::table('tutor_profiles')->where('id', $profile->id)->update(['modes' => json_encode(array_values(array_unique($normalized)))]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table): void {
            $table->dropUnique('enquiries_student_submission_unique');
            $table->dropColumn('submission_token');
        });
    }
};
