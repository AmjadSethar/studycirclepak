<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['slug', 'name', 'description', 'icon', 'color'];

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
