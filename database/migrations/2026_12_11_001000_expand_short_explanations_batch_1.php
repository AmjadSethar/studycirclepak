<?php

use App\Models\Question;
use Illuminate\Database\Migrations\Migration;

/**
 * Explanations, batch 1: the 520 shortest explanations in Pakistan Studies, General Knowledge, English, Everyday
 * Science and Islamiat (27 characters or fewer, e.g. "Article 75.") are replaced with fuller ones that give the reason.
 * Thin question pages were being left out of Google's index ("Crawled - currently not indexed").
 * An explanation is only replaced while it still reads exactly as before, so edits made in the admin panel are kept.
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
        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-1.json')), true);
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
