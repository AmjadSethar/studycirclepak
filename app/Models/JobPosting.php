<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A single job advertisement. Open until an admin closes it or its last date passes. */
class JobPosting extends Model
{
    protected $fillable = [
        'slug', 'title', 'organization', 'exam_id', 'testing_agency', 'posts', 'pay_scale', 'qualification',
        'age_limit', 'location', 'posted_on', 'last_date', 'apply_url', 'advertisement_url', 'description', 'status',
    ];

    protected function casts(): array
    {
        return ['posted_on' => 'date', 'last_date' => 'date', 'posts' => 'integer'];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    /** Open = not closed by an admin and the last date (if any) has not passed. */
    public function isOpen(): bool
    {
        return $this->status === 'Open' && ($this->last_date === null || ! $this->last_date->isBefore(today()));
    }

    public function scopeOpen(Builder $query): void
    {
        $query->where('status', 'Open')
            ->where(fn ($q) => $q->whereNull('last_date')->orWhereDate('last_date', '>=', today()));
    }

    public function scopeClosed(Builder $query): void
    {
        $query->where(fn ($q) => $q->where('status', '!=', 'Open')->orWhereDate('last_date', '<', today()));
    }

    public function url(): string
    {
        return route('jobs.posting', $this->slug);
    }

    /** "3 days left", "Last day today", "Closed" — for listings. */
    public function deadlineLabel(): string
    {
        if (! $this->isOpen()) {
            return 'Closed';
        }
        if ($this->last_date === null) {
            return 'Open until filled';
        }
        $days = (int) today()->diffInDays($this->last_date, false);

        return match (true) {
            $days === 0 => 'Last day today',
            $days === 1 => '1 day left',
            default => "$days days left",
        };
    }
}
