<?php

use App\Models\Question;
use Illuminate\Database\Migrations\Migration;

/**
 * A few exam-pattern questions from rounds 2 and 3 repeat an older question whose answer is worded differently
 * ("4" vs "Four", "Hassanally" vs "Hassan Ali"), so the duplicate check missed them. The newer copy is set to
 * Rejected (hidden everywhere, but attempts and bookmarks stay valid) and its exam tags move to the older one.
 *
 * The older PAKISTAN arrangement question is the exception: it claims A appears three times and gives 6,720,
 * but the answer is 8! / 2! = 20,160, which is not among its options. That one is rejected and the new copy stays.
 *
 * DatabaseSeeder runs this again after seeding, because on a fresh database the rows only exist by then.
 */
return new class extends Migration
{
    /** newer duplicate => older question that stays */
    private const KEEP_OLDER = [
        'Choose the word closest in meaning to METICULOUS.' => 'Choose the word closest in meaning to "Meticulous".',
        'Choose the word most nearly OPPOSITE in meaning to FRUGAL.' => 'Choose the word most nearly OPPOSITE in meaning to "Frugal".',
        'Choose the word most nearly OPPOSITE in meaning to BELLIGERENT.' => 'Choose the word most nearly OPPOSITE in meaning to "Belligerent".',
        "What does the idiom 'a blessing in disguise' mean?" => 'What does the idiom "A blessing in disguise" mean?',
        "What does the idiom 'to hit the nail on the head' mean?" => 'What does the idiom "To hit the nail on the head" mean?',
        'How many chambers does the human heart have?' => 'How many chambers does the human heart have?',
        'Sindh Madressatul Islam, where Quaid-e-Azam studied, was founded in 1885 by:' => 'Sindh Madressatul Islam in Karachi, where Quaid-e-Azam studied, was founded in 1885 by:',
    ];

    private const WRONG_ANSWER = 'In how many different ways can the letters of the word "PAKISTAN" be arranged?';

    public function up(): void
    {
        foreach (self::KEEP_OLDER as $newer => $older) {
            $copies = Question::where('text', $newer)
                ->where(fn ($q) => $q->where('tags', 'like', '%batch-2026-12-ep2%')->orWhere('tags', 'like', '%batch-2026-12-ep3%'))
                ->get();
            $examTags = $copies->flatMap(fn (Question $q) => array_filter($q->tags ?? [], fn ($t) => str_starts_with($t, 'exam-')))->unique();
            if ($examTags->isEmpty()) {
                continue;
            }

            Question::where('text', $older)->whereNotIn('id', $copies->pluck('id'))->each(function (Question $question) use ($examTags) {
                $question->tags = array_values(array_unique([...($question->tags ?? []), ...$examTags]));
                $question->saveQuietly();
            });
            $copies->each(function (Question $question) {
                $question->status = 'Rejected';
                $question->saveQuietly();
            });
        }

        Question::where('text', self::WRONG_ANSWER)->where('correct_answer', 'D')->where('option_d', '6,720 ways')
            ->update(['status' => 'Rejected']);
    }

    public function down(): void
    {
        // Rejected questions can be restored from the admin panel if needed.
    }
};
