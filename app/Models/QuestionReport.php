<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A visitor's report that a question is wrong, unclear or a duplicate. Reviewed by admins/moderators. */
class QuestionReport extends Model
{
    public const REASONS = [
        'wrong-answer' => 'The marked answer is wrong',
        'typo' => 'Typo or unclear wording',
        'bad-options' => 'Options are wrong or repeated',
        'outdated' => 'Information is out of date',
        'duplicate' => 'Duplicate question',
        'other' => 'Something else',
    ];

    public const STATUSES = ['Open', 'Resolved', 'Dismissed'];

    protected $fillable = ['question_id', 'user_id', 'reason', 'details', 'status', 'ip_address'];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reasonLabel(): string
    {
        return self::REASONS[$this->reason] ?? $this->reason;
    }
}
