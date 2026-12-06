<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Singleton row (id = 1) holding site-wide admin configuration. */
class SiteSetting extends Model
{
    protected $fillable = ['site_name', 'tagline', 'support_email', 'about_text', 'maintenance_mode', 'allow_registration', 'allow_submissions'];

    protected function casts(): array
    {
        return ['maintenance_mode' => 'boolean', 'allow_registration' => 'boolean', 'allow_submissions' => 'boolean'];
    }

    private static ?SiteSetting $cached = null;

    public static function current(): SiteSetting
    {
        return static::$cached ??= static::firstOrCreate(['id' => 1], [
            'about_text' => 'StudyCirclePak is an online preparation portal for government jobs, private jobs, recruitment tests and competitive exams.',
        ]);
    }

    public static function forget(): void
    {
        static::$cached = null;
    }
}
