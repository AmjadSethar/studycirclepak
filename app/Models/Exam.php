<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    /** University admission test groups; their pages link to each other instead of listing jobs. */
    public const UNIVERSITY_SLUGS = ['giki', 'nust-net', 'fast-nu', 'uet-ecat', 'university-entry-tests'];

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
    /** "CSS (Central Superior Services)" -> "CSS", "FPSC Recruitment Tests" -> "FPSC", "Law Tests (LAT & Law-GAT)" -> "Law". */
    public function isUniversity(): bool
    {
        return in_array($this->slug, self::UNIVERSITY_SLUGS, true);
    }

    /** Competitive and aptitude exams with no job advertisements of their own: their pages show preparation only. */
    public const NO_JOBS_SLUGS = ['css', 'pms', 'hat', 'gre', 'law-tests'];

    /** Whether the exam's page and card show open jobs (recruitment test groups only). */
    public function hasJobs(): bool
    {
        return ! $this->isUniversity() && ! in_array($this->slug, self::NO_JOBS_SLUGS, true);
    }

    /** Public page: /admission-tests/{slug} for university admission tests, /jobs/{slug} for recruitment exams. */
    public function url(): string
    {
        return route($this->isUniversity() ? 'admissions.show' : 'jobs.show', $this->slug);
    }

    public function shortName(): string
    {
        return trim(preg_replace('/\s*(\(.*\)|Recruitment Tests|Tests)\s*$/', '', preg_replace('/\s*\(.*\)$/', '', $this->name))) ?: $this->name;
    }

    public function openJobsCount(): int
    {
        return (int) ($this->open_jobs_count ?? $this->jobPostings()->open()->count());
    }
}
