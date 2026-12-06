<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionSubmission extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'explanation', 'category',
        'subject', 'difficulty', 'source', 'year', 'status', 'submitted_by_id', 'submitted_at', 'question_id',
    ];

    protected function casts(): array
    {
        return ['submitted_at' => 'datetime', 'year' => 'integer'];
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_id');
    }

    /** The live question this submission published when it was approved. */
    public function publishedQuestion(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function options(): array
    {
        return ['A' => $this->option_a, 'B' => $this->option_b, 'C' => $this->option_c, 'D' => $this->option_d];
    }
}
