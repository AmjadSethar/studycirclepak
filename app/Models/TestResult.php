<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestResult extends Model
{
    use HasUlids;

    public $timestamps = false;

    protected $fillable = ['user_id', 'test_id', 'test_title', 'taken_at', 'score', 'total_questions', 'correct', 'incorrect', 'skipped', 'accuracy', 'time_taken_seconds', 'ranked'];

    protected function casts(): array
    {
        return ['taken_at' => 'datetime', 'ranked' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(PracticeTest::class, 'test_id');
    }

    public function subjectBreakdown(): HasMany
    {
        return $this->hasMany(SubjectBreakdown::class);
    }

    /** Subjects answered with >= 80% accuracy in this result. */
    public function strongAreas(): array
    {
        return $this->subjectBreakdown->where('accuracy', '>=', 80)->pluck('subject')->values()->all();
    }

    /** Subjects answered with < 60% accuracy in this result. */
    public function weakAreas(): array
    {
        return $this->subjectBreakdown->where('accuracy', '<', 60)->pluck('subject')->values()->all();
    }
}
