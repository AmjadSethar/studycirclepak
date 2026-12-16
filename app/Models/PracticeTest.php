<?php

namespace App\Models;

use App\Services\StudyStats;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class PracticeTest extends Model
{
    protected $fillable = ['slug', 'title', 'description', 'category_id', 'category_mix', 'question_count', 'duration_minutes', 'difficulty', 'attempts', 'rating', 'kind', 'exam_id'];

    /** Tests whose exam-tagged half comes from a narrower tag than "exam-<exam slug>". */
    public const TEST_TAGS = [
        // The GIKI Management Sciences test is business maths, not the FSc calculus of the engineering test.
        'giki-bs-management-sciences-mock' => 'exam-giki-management',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'float', 'attempts' => 'integer', 'question_count' => 'integer', 'duration_minutes' => 'integer',
            'category_mix' => 'array', // optional ordered list [{"category": slug, "count": n}, ...], see sections()
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function isMixed(): bool
    {
        return ! empty($this->category_mix);
    }

    /**
     * Sections of a multi-category test, in paper order: [['category' => Category, 'count' => int], ...].
     * Categories that no longer exist are dropped. Empty for single-category tests.
     */
    public function sections(): Collection
    {
        if (! $this->isMixed()) {
            return collect();
        }
        // Stored as a list (not a {slug: count} object) because MySQL JSON columns re-sort object keys.
        $mix = collect($this->category_mix)->map(fn ($row) => ['slug' => (string) ($row['category'] ?? ''), 'count' => (int) ($row['count'] ?? 0)]);
        $categories = Category::whereIn('slug', $mix->pluck('slug'))->get()->keyBy('slug');

        return $mix->filter(fn ($row) => $categories->has($row['slug']) && $row['count'] > 0)
            ->map(fn ($row) => ['category' => $categories[$row['slug']], 'count' => $row['count']])
            ->values();
    }

    /** Number of questions a sitting will contain. */
    public function totalQuestions(): int
    {
        return $this->isMixed() ? (int) $this->sections()->sum('count') : $this->question_count;
    }

    /**
     * Draws the questions for one sitting.
     * Mixed tests pull each section from its own category (shuffled within the section, sections kept in order).
     * If a section has too few questions at the test's difficulty, it is topped up from any difficulty in that category.
     *
     * Tests that belong to an exam (CSS, FPSC, ...) first take up to half of each section from questions tagged
     * "exam-<exam slug>": questions written on the sub-topics that exam's past papers keep asking about. The other half
     * stays random, so repeat sittings still vary.
     */
    public function drawQuestions(): Collection
    {
        $examTag = self::TEST_TAGS[$this->slug] ?? ($this->exam ? 'exam-' . $this->exam->slug : null);

        if (! $this->isMixed() && $examTag === null) {
            return StudyStats::pickQuestions($this->category->slug, null, $this->difficulty, min(200, $this->question_count));
        }

        $sections = $this->isMixed() ? $this->sections()
            : collect([['category' => $this->category, 'count' => min(200, $this->question_count)]]);

        return $sections->flatMap(function ($section) use ($examTag) {
            $base = fn () => Question::approved()->where('category_id', $section['category']->id);
            $count = $section['count'];

            $picked = $examTag === null ? collect()
                : $base()->where('tags', 'like', '%"' . $examTag . '"%')->inRandomOrder()->take(intdiv($count + 1, 2))->get();
            $picked = $picked->concat($base()->whereNotIn('id', $picked->pluck('id'))
                ->when($this->difficulty !== 'Mixed', fn ($q) => $q->where('difficulty', $this->difficulty))
                ->inRandomOrder()->take($count - $picked->count())->get());
            if ($picked->count() < $count) {
                $picked = $picked->concat($base()->whereNotIn('id', $picked->pluck('id'))
                    ->inRandomOrder()->take($count - $picked->count())->get());
            }

            return $picked->shuffle();
        })->take(200)->values();
    }
}
