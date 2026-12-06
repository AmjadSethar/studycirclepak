<?php

namespace App\Models;

use App\Services\StudyStats;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class PracticeTest extends Model
{
    protected $fillable = ['slug', 'title', 'description', 'category_id', 'category_mix', 'question_count', 'duration_minutes', 'difficulty', 'attempts', 'rating', 'kind', 'exam_id'];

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
     */
    public function drawQuestions(): Collection
    {
        if (! $this->isMixed()) {
            return StudyStats::pickQuestions($this->category->slug, null, $this->difficulty, min(200, $this->question_count));
        }

        return $this->sections()->flatMap(function ($section) {
            $base = fn () => Question::approved()->where('category_id', $section['category']->id);
            $picked = $base()->when($this->difficulty !== 'Mixed', fn ($q) => $q->where('difficulty', $this->difficulty))
                ->inRandomOrder()->take($section['count'])->get();
            if ($picked->count() < $section['count']) {
                $picked = $picked->concat($base()->whereNotIn('id', $picked->pluck('id'))
                    ->inRandomOrder()->take($section['count'] - $picked->count())->get());
            }

            return $picked;
        })->take(200)->values();
    }
}
