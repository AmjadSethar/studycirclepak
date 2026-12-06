<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * View helpers used across Blade templates (aliased as `Ui`).
 * Maps the original app's Lucide icon names to Bootstrap Icons, and Tailwind color/tone names to CSS classes.
 */
class Ui
{
    /** Lucide icon name (as stored in the DB) => Bootstrap Icons name. */
    public const ICONS = [
        'Globe2' => 'globe2',
        'BookOpen' => 'book',
        'Calculator' => 'calculator',
        'Cpu' => 'cpu',
        'Newspaper' => 'newspaper',
        'Landmark' => 'bank',
        'BookMarked' => 'bookmark-star',
        'FlaskConical' => 'droplet-half',
        'Brain' => 'lightbulb',
        'MessagesSquare' => 'chat-square-text',
        'ShieldCheck' => 'shield-check',
        'GraduationCap' => 'mortarboard',
        'Wrench' => 'wrench',
        'Stethoscope' => 'heart-pulse',
        'Flag' => 'flag',
        'Target' => 'bullseye',
        'Flame' => 'fire',
        'Trophy' => 'trophy',
        'Star' => 'star',
        'CalendarCheck' => 'calendar-check',
        'Medal' => 'award',
        'Users' => 'people',
        'Gavel' => 'hammer',
        'Zap' => 'lightning-charge',
        'TestTube' => 'eyedropper',
        'Leaf' => 'tree',
        'Presentation' => 'easel',
        'PenLine' => 'pen',
        'TrendingUp' => 'graph-up-arrow',
        'Building' => 'bank2',
        'UsersRound' => 'people-fill',
        'Smile' => 'emoji-smile',
        'Globe' => 'globe-americas',
        'BarChart' => 'bar-chart-line',
        'Library' => 'book-half',
        'Wallet' => 'wallet2',
        'Briefcase' => 'briefcase',
        'Megaphone' => 'megaphone',
        'Receipt' => 'receipt',
        'FileSearch' => 'file-earmark-text',
        'Code' => 'code-slash',
        'Sprout' => 'flower1',
        'Dumbbell' => 'person-arms-up',
        'Plug' => 'plug',
        'Construction' => 'cone-striped',
        'Cog' => 'gear-wide-connected',
    ];

    public const COLORS = ['blue', 'indigo', 'violet', 'cyan', 'amber', 'emerald', 'teal', 'rose', 'orange', 'pink'];

    public const DIFFICULTIES = ['Easy', 'Medium', 'Hard', 'Mixed'];

    public const STATUSES = ['Pending', 'Approved', 'Rejected', 'Needs Revision'];

    public static function icon(?string $name): string
    {
        return 'bi-' . (self::ICONS[$name] ?? 'award');
    }

    /** CSS class for a soft colored icon tile (e.g. category color "blue"). */
    public static function colorTone(?string $color): string
    {
        return 'tone-' . (in_array($color, self::COLORS, true) ? $color : 'blue');
    }

    public static function difficultyTone(string $difficulty): string
    {
        return match ($difficulty) {
            'Easy' => 'success',
            'Medium' => 'warning',
            'Hard' => 'danger',
            default => 'accent',
        };
    }

    public static function statusTone(string $status): string
    {
        return match ($status) {
            'Approved' => 'success',
            'Pending' => 'warning',
            'Rejected' => 'danger',
            default => 'accent',
        };
    }

    public static function activityTone(string $type): string
    {
        return match ($type) {
            'submission' => 'brand',
            'test' => 'success',
            'payment' => 'accent',
            default => 'neutral',
        };
    }

    public static function scoreClass(int $score): string
    {
        return $score >= 70 ? 'text-success' : ($score >= 50 ? 'text-warning' : 'text-danger');
    }

    /** mm:ss */
    public static function duration(int $seconds): string
    {
        return sprintf('%02d:%02d', intdiv($seconds, 60), $seconds % 60);
    }

    /** "Sep 14, 2026" */
    public static function date(?CarbonInterface $date): string
    {
        return $date ? $date->format('M j, Y') : '';
    }

    public static function relative(?CarbonInterface $date): string
    {
        if (! $date) {
            return '';
        }
        $minutes = (int) round($date->diffInMinutes(now(), true));
        if ($minutes < 1) {
            return 'just now';
        }
        if ($minutes < 60) {
            return "{$minutes}m ago";
        }
        $hours = (int) round($minutes / 60);
        if ($hours < 24) {
            return "{$hours}h ago";
        }
        $days = (int) round($hours / 24);

        return $days < 30 ? "{$days}d ago" : self::date($date);
    }

    public static function number(int|float $value): string
    {
        return number_format($value);
    }
}
