<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subject extends Model
{
    protected $fillable = ['category_id', 'name', 'slug'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Approved questions in this topic (questions store the topic by name). */
    public function questions()
    {
        return Question::approved()->where('category_id', $this->category_id)->where('subject', $this->name);
    }
}
