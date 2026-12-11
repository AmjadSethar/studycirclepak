<?php

use App\Models\Question;
use Illuminate\Database\Migrations\Migration;

/**
 * Explanations, batch 8: the next 520 shortest explanations in Pakistan Studies, General Knowledge, English, Everyday
 * Science and Islamiat (46-49 characters, e.g. "The ballpoint pen was invented by László Bíró.") are replaced with fuller ones.
 * Same rules as batch 1: an explanation is only replaced while it still reads exactly as before.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->swap('old', 'new');
    }

    public function down(): void
    {
        $this->swap('new', 'old');
    }

    /** One query finds every candidate row (question text is not indexed), then each is checked in PHP. */
    private function swap(string $from, string $to): void
    {
        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-8.json')), true);
        $byKey = [];
        foreach ($items as $item) {
            $byKey[$item['question'] . "
" . $item[$from]] = $item[$to];
        }

        Question::whereIn('explanation', array_unique(array_column($items, $from)))->get(['id', 'text', 'explanation'])
            ->each(function (Question $question) use ($byKey) {
                $new = $byKey[$question->text . "
" . $question->explanation] ?? null;
                if ($new !== null) {
                    Question::whereKey($question->id)->update(['explanation' => $new]);
                }
            });
    }
};
