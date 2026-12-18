<?php

use App\Models\Question;
use Illuminate\Database\Migrations\Migration;

/**
 * Explanations, batch 16: the 520 shortest explanations in Verbal Reasoning and Analytical Reasoning (14-41 characters,
 * e.g. "Place of work.") are replaced with fuller ones explaining the relationship, the meaning or the working.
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
        $items = json_decode(file_get_contents(database_path('seeders/data/explanations/explanations-16.json')), true);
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
