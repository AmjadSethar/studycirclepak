<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    protected $fillable = ['slug', 'name', 'organization', 'description', 'icon', 'category_tags', 'job_count', 'applicants', 'status'];

    protected function casts(): array
    {
        return ['category_tags' => 'array', 'job_count' => 'integer'];
    }

    public function tests(): HasMany
    {
        return $this->hasMany(PracticeTest::class);
    }

    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }

    /** Eager-load with Exam::withOpenJobs() to avoid one query per exam. */
    public function scopeWithOpenJobs($query): void
    {
        $query->withCount(['jobPostings as open_jobs_count' => fn ($q) => $q->open()]);
    }

    /** Number of job postings currently open in this exam group. */
    public function openJobsCount(): int
    {
        return (int) ($this->open_jobs_count ?? $this->jobPostings()->open()->count());
    }
}
