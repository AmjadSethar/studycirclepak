<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'avatar_color', 'membership', 'role', 'status', 'xp', 'streak', 'joined_at'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'joined_at' => 'datetime',
            'last_active_on' => 'date',
            'xp' => 'integer',
            'streak' => 'integer',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    public function isModerator(): bool
    {
        return $this->role === 'Moderator';
    }

    /** Admins and moderators: can review member submissions and reported questions. */
    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->isModerator();
    }

    /** Where this user lands after logging in. */
    public function homeUrl(): string
    {
        return match (true) {
            $this->isAdmin() => route('admin.dashboard'),
            $this->isModerator() => route('admin.review'),
            default => route('dashboard'),
        };
    }

    /** Consecutive active days, counting today or yesterday as still "on" (a streak breaks after a missed day). */
    public function currentStreak(): int
    {
        $last = $this->last_active_on;
        if (! $last) {
            return 0;
        }

        return $last->isToday() || $last->isYesterday() ? (int) $this->streak : 0;
    }

    /** Called when the user finishes a test or practice session. */
    public function recordActivity(): void
    {
        $last = $this->last_active_on;
        if ($last && $last->isToday()) {
            return;
        }
        $this->forceFill([
            'streak' => $last && $last->isYesterday() ? $this->streak + 1 : 1,
            'last_active_on' => now()->toDateString(),
        ])->save();
    }

    public function isActive(): bool
    {
        return $this->status === 'Active';
    }

    public function firstName(): string
    {
        return explode(' ', trim($this->name))[0] ?? $this->name;
    }

    public function initial(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1));
    }

    public function testResults(): HasMany
    {
        return $this->hasMany(TestResult::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(QuestionSubmission::class, 'submitted_by_id');
    }

    public function bookmarkedQuestions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'bookmarks')->withPivot('created_at');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
