<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tutor_profiles', function (Blueprint $table) {
            $table->decimal('fee_per_minute', 8, 2)->nullable();
            $table->json('languages')->nullable();
        });

        // Preserve existing session fees. Only copy a minute rate when every
        // existing duration has the same rate to two decimal places.
        foreach (DB::table('tutor_rates')->where('duration_minutes', '>', 0)->get()->groupBy('tutor_profile_id') as $id => $rates) {
            $minuteRates = $rates->map(fn ($rate) => $rate->fee_inr / $rate->duration_minutes);
            $rate = $minuteRates->first();
            if ($rate >= 1 && $rate <= 16000 && $minuteRates->every(fn ($value) => abs($value - round($rate, 2)) < 0.00001)) {
                DB::table('tutor_profiles')->where('id', $id)->update(['fee_per_minute' => round($rate, 2)]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('tutor_profiles', fn (Blueprint $table) => $table->dropColumn(['fee_per_minute', 'languages']));
    }
};
