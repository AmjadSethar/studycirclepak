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

    /**
     * Current Affairs is split into two sections, each a group of its topics (subject names).
     * Pages: /current-affairs/pakistan and /current-affairs/world.
     */
    public const CURRENT_AFFAIRS_SECTIONS = [
        'pakistan' => [
            'name' => 'Pakistan Current Affairs',
            'intro' => 'Pakistan affairs, the economy and who holds which office: President, PM, ministers, governors, chief ministers, chief justices, service chiefs and police chiefs.',
            'topics' => ['Pakistan Affairs', 'Pakistan Office Holders'],
        ],
        'world' => [
            'name' => 'World Current Affairs',
            'intro' => 'World affairs, world leaders, foreign ministers, ambassadors to Pakistan, heads of international organisations, and international sports and awards.',
            'topics' => ['World Affairs', 'World Leaders', 'Foreign Ministers', 'Ambassadors', 'International Organisations', 'Sports & Awards'],
        ],
    ];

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
