<?php

use App\Models\Question;
use Illuminate\Database\Migrations\Migration;

/**
 * Bank audit fix: eight voltmeter-multiplier explanations showed the meter
 * current rounded away ("50 ÷ 0 − 10"). The answers were right; only the
 * working is corrected here.
 */
return new class extends Migration
{
    private const FIXES = [
        'R_s = V ÷ I_m − R_m = 50 ÷ 0 − 10 = 24990 Ω.'
            => 'R_s = V ÷ I_m − R_m = 50 ÷ 0.002 − 10 = 24990 Ω.',
        'R_s = V ÷ I_m − R_m = 100 ÷ 0 − 50 = 99950 Ω.'
            => 'R_s = V ÷ I_m − R_m = 100 ÷ 0.001 − 50 = 99950 Ω.',
        'R_s = V ÷ I_m − R_m = 100 ÷ 0.01 − 50 = 19950 Ω.'
            => 'R_s = V ÷ I_m − R_m = 100 ÷ 0.005 − 50 = 19950 Ω.',
        'R_s = V ÷ I_m − R_m = 50 ÷ 0 − 50 = 24950 Ω.'
            => 'R_s = V ÷ I_m − R_m = 50 ÷ 0.002 − 50 = 24950 Ω.',
        'R_s = V ÷ I_m − R_m = 10 ÷ 0.01 − 10 = 1990 Ω.'
            => 'R_s = V ÷ I_m − R_m = 10 ÷ 0.005 − 10 = 1990 Ω.',
        'R_s = V ÷ I_m − R_m = 10 ÷ 0 − 50 = 4950 Ω.'
            => 'R_s = V ÷ I_m − R_m = 10 ÷ 0.002 − 50 = 4950 Ω.',
        'R_s = V ÷ I_m − R_m = 50 ÷ 0 − 100 = 49900 Ω.'
            => 'R_s = V ÷ I_m − R_m = 50 ÷ 0.001 − 100 = 49900 Ω.',
        'R_s = V ÷ I_m − R_m = 10 ÷ 0.01 − 50 = 1950 Ω.'
            => 'R_s = V ÷ I_m − R_m = 10 ÷ 0.005 − 50 = 1950 Ω.',
    ];

    public function up(): void
    {
        foreach (self::FIXES as $old => $new) {
            Question::where('explanation', $old)->update(['explanation' => $new]);
        }
    }

    public function down(): void
    {
        //
    }
};
