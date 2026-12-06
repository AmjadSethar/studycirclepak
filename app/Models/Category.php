<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['slug', 'name', 'description', 'icon', 'color'];

    /** The core exam subjects (the first batch), shown first in this order on the home and quizzes pages. */
    public const CORE = ['general-knowledge', 'english', 'mathematics', 'everyday-science', 'pakistan-studies', 'islamiat',
        'current-affairs', 'computer-science', 'analytical-reasoning', 'verbal-reasoning', 'law'];

    /** Core subjects first (in CORE order), then everything else alphabetically. */
    public static function coreFirst(Collection $categories): Collection
    {
        return $categories->sortBy(fn ($c) => [
            ($i = array_search($c->slug, self::CORE, true)) === false ? count(self::CORE) : $i,
            $c->name,
        ])->values();
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class)->orderBy('name');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function approvedQuestions(): HasMany
    {
        return $this->hasMany(Question::class)->where('status', 'Approved');
    }

    public function tests(): HasMany
    {
        return $this->hasMany(PracticeTest::class);
    }

    /** All categories (alphabetical) with approved-question and test counts as question_count / test_count. */
    public static function withStats()
    {
        return static::query()
            ->withCount(['approvedQuestions as question_count', 'tests as test_count'])
            ->orderBy('name')
            ->get();
    }
}
