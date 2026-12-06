<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectBreakdown extends Model
{
    public $timestamps = false;

    protected $fillable = ['test_result_id', 'subject', 'correct', 'total', 'accuracy'];

    protected function casts(): array
    {
        return ['correct' => 'integer', 'total' => 'integer', 'accuracy' => 'integer'];
    }
}
