<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['type', 'message', 'user_id', 'timestamp'];

    protected function casts(): array
    {
        return ['timestamp' => 'datetime'];
    }

    public static function record(string $type, string $message, ?int $userId = null): void
    {
        static::create(['type' => $type, 'message' => $message, 'user_id' => $userId, 'timestamp' => now()]);
    }
}
