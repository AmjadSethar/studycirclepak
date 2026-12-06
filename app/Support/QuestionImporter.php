<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Bulk-imports MCQs from a CSV file (UTF-8, first row = headers).
 *
 * Required columns: question, option_a, option_b, option_c, option_d, correct_answer, explanation, category, subject
 * Optional columns: topic, difficulty, source, year, tags, status
 *
 * - category may be the category slug or name (case-insensitive).
 * - correct_answer accepts A–D (or 1–4).
 * - tags are separated by "|", ";" or ",".
 * - Rows with the same question text and options as an existing question (or an earlier row) are skipped as duplicates.
 * - Subjects that don't exist yet under the category are created.
 */
class QuestionImporter
{
    public const COLUMNS = [
        'question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'explanation',
        'category', 'subject', 'topic', 'difficulty', 'source', 'year', 'tags', 'status',
    ];

    public const REQUIRED = ['question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'explanation', 'category', 'subject'];

    /** Alternative header spellings => canonical column name. */
    private const ALIASES = [
        'text' => 'question', 'question_text' => 'question',
        'a' => 'option_a', 'b' => 'option_b', 'c' => 'option_c', 'd' => 'option_d',
        'option_1' => 'option_a', 'option_2' => 'option_b', 'option_3' => 'option_c', 'option_4' => 'option_d',
        'answer' => 'correct_answer', 'correct' => 'correct_answer', 'correct_option' => 'correct_answer',
        'category_slug' => 'category', 'category_name' => 'category',
    ];

    public function __construct(
        private string $defaultStatus = 'Approved',
        private string $defaultSource = 'StudyCirclePak Team',
        private ?int $createdById = null,
        private string $createdByName = 'StudyCirclePak Team',
        private bool $dryRun = false,
    ) {
    }

    /**
     * @return array{imported:int, duplicates:int, errors:array<int,string>, subjects_created:array<int,string>, total:int}
     */
    public function import(string $path): array
    {
        $result = ['imported' => 0, 'duplicates' => 0, 'errors' => [], 'subjects_created' => [], 'total' => 0];

        $handle = @fopen($path, 'r');
        if (! $handle) {
            $result['errors'][] = 'The file could not be read.';

            return $result;
        }

        try {
            $header = $this->readHeader($handle);
            $missing = array_diff(self::REQUIRED, $header);
            if ($missing) {
                $result['errors'][] = 'Missing required column(s): ' . implode(', ', $missing) . '. Download the template to see the expected headers.';

                return $result;
            }

            $categories = $this->categoryLookup();
            $subjects = Subject::all()->groupBy('category_id')
                ->map(fn ($list) => $list->keyBy(fn ($s) => mb_strtolower($s->name)));
            $seen = Question::get(['text', 'option_a', 'option_b', 'option_c', 'option_d'])
                ->mapWithKeys(fn ($q) => [$this->fingerprint($q->toArray()) => true])->all();

            DB::transaction(function () use ($handle, $header, $categories, &$subjects, &$seen, &$result) {
                $line = 1;
                while (($cells = fgetcsv($handle, 0, ',', '"', '')) !== false) {
                    $line++;
                    if ($cells === [null] || trim(implode('', $cells)) === '') {
                        continue; // blank line
                    }
                    $result['total']++;

                    $row = [];
                    foreach ($header as $i => $column) {
                        if ($column !== null) {
                            $row[$column] = trim((string) ($cells[$i] ?? ''));
                        }
                    }

                    [$data, $error] = $this->normalise($row, $categories);
                    if ($error) {
                        $result['errors'][$line] = $error;
                        continue;
                    }

                    $key = $this->fingerprint($data);
                    if (isset($seen[$key])) {
                        $result['duplicates']++;
                        continue;
                    }
                    $seen[$key] = true;

                    $subjectKey = mb_strtolower($data['subject']);
                    if (! isset($subjects[$data['category_id']][$subjectKey])) {
                        $subject = $this->dryRun
                            ? new Subject(['name' => $data['subject']])
                            : Subject::create(['category_id' => $data['category_id'], 'name' => $data['subject'], 'slug' => Str::slug($data['subject'])]);
                        $subjects[$data['category_id']] = ($subjects[$data['category_id']] ?? collect())->put($subjectKey, $subject);
                        $result['subjects_created'][] = $data['subject'];
                    } else {
                        $data['subject'] = $subjects[$data['category_id']][$subjectKey]->name; // use existing capitalisation
                    }

                    if (! $this->dryRun) {
                        Question::create($data + ['created_by_id' => $this->createdById, 'created_by_name' => $this->createdByName]);
                    }
                    $result['imported']++;
                }
            });
        } finally {
            fclose($handle);
        }

        return $result;
    }

    /** CSV text of the template: headers plus one example row. */
    public static function template(): string
    {
        $out = fopen('php://temp', 'r+');
        fputcsv($out, self::COLUMNS, ',', '"', '');
        fputcsv($out, [
            'Which planet is known as the Red Planet?', 'Venus', 'Mars', 'Jupiter', 'Mercury', 'B',
            'Iron oxide (rust) on its surface gives Mars its reddish colour.', 'general-knowledge', 'World Geography',
            'Astronomy', 'Easy', 'StudyCirclePak Team', date('Y'), 'planets|solar-system', 'Approved',
        ], ',', '"', '');
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return "\u{FEFF}" . $csv; // BOM so Excel opens it as UTF-8
    }

    /** @return array<int, string|null> column name per index (null = ignored column) */
    private function readHeader($handle): array
    {
        $cells = fgetcsv($handle, 0, ',', '"', '') ?: [];

        return array_map(function ($cell) {
            $name = Str::of((string) $cell)->replace("\u{FEFF}", '')->trim()->lower()->replaceMatches('/[\s\-]+/', '_')->toString();
            $name = self::ALIASES[$name] ?? $name;

            return in_array($name, self::COLUMNS, true) ? $name : null;
        }, $cells);
    }

    /** @return array<string,int> lower-cased slug and name => category id */
    private function categoryLookup(): array
    {
        $lookup = [];
        foreach (Category::all(['id', 'slug', 'name']) as $c) {
            $lookup[mb_strtolower($c->slug)] = $c->id;
            $lookup[mb_strtolower($c->name)] = $c->id;
        }

        return $lookup;
    }

    /** @return array{0: array|null, 1: string|null} [question attributes, error message] */
    private function normalise(array $row, array $categories): array
    {
        $answer = strtoupper($row['correct_answer'] ?? '');
        $answer = ['1' => 'A', '2' => 'B', '3' => 'C', '4' => 'D'][$answer] ?? $answer;
        $difficulty = ucfirst(strtolower($row['difficulty'] ?? '')) ?: 'Medium';
        $status = $row['status'] ?? '';
        $status = collect(Ui::STATUSES)->first(fn ($s) => strcasecmp($s, $status) === 0) ?? ($status === '' ? $this->defaultStatus : $status);
        $categoryId = $categories[mb_strtolower($row['category'] ?? '')] ?? null;

        $data = [
            'text' => $row['question'] ?? '',
            'option_a' => $row['option_a'] ?? '', 'option_b' => $row['option_b'] ?? '',
            'option_c' => $row['option_c'] ?? '', 'option_d' => $row['option_d'] ?? '',
            'correct_answer' => $answer,
            'explanation' => $row['explanation'] ?? '',
            'category_id' => $categoryId,
            'subject' => $row['subject'] ?? '',
            'topic' => ($row['topic'] ?? '') ?: ($row['subject'] ?? ''),
            'difficulty' => $difficulty,
            'source' => ($row['source'] ?? '') ?: $this->defaultSource,
            'year' => ($row['year'] ?? '') === '' ? (int) date('Y') : $row['year'],
            'tags' => array_values(array_filter(array_map('trim', preg_split('/[|;,]/', $row['tags'] ?? '')))),
            'status' => $status,
        ];

        if ($categoryId === null) {
            return [null, 'Unknown category "' . ($row['category'] ?? '') . '".'];
        }

        $validator = Validator::make($data, [
            'text' => ['required', 'string', 'max:5000'],
            'option_a' => ['required', 'string', 'max:1000'],
            'option_b' => ['required', 'string', 'max:1000'],
            'option_c' => ['required', 'string', 'max:1000'],
            'option_d' => ['required', 'string', 'max:1000'],
            'correct_answer' => ['required', Rule::in(Question::OPTION_KEYS)],
            'explanation' => ['required', 'string', 'max:5000'],
            'subject' => ['required', 'string', 'max:255'],
            'topic' => ['string', 'max:255'],
            'difficulty' => [Rule::in(['Easy', 'Medium', 'Hard'])],
            'source' => ['string', 'max:255'],
            'year' => ['integer', 'min:1950', 'max:' . (now()->year + 1)],
            'status' => [Rule::in(Ui::STATUSES)],
        ], [
            'text.required' => 'The question text is empty.',
            'correct_answer.in' => 'correct_answer must be A, B, C or D.',
            'difficulty.in' => 'difficulty must be Easy, Medium or Hard.',
            'status.in' => 'status must be one of: ' . implode(', ', Ui::STATUSES) . '.',
        ]);
        if ($validator->fails()) {
            return [null, $validator->errors()->first()];
        }

        $options = array_map(fn ($k) => mb_strtolower($data['option_' . strtolower($k)]), Question::OPTION_KEYS);
        if (count(array_unique($options)) < 4) {
            return [null, 'Two or more options are identical.'];
        }

        $data['year'] = (int) $data['year'];

        return [$data, null];
    }

    /** Same question text + same set of options (in any order) = duplicate. */
    private function fingerprint(array $q): string
    {
        $norm = fn ($s) => mb_strtolower(preg_replace('/\s+/u', ' ', trim((string) $s)));
        $options = array_map($norm, [$q['option_a'], $q['option_b'], $q['option_c'], $q['option_d']]);
        sort($options);

        return $norm($q['text']) . '|' . implode('|', $options);
    }
}
