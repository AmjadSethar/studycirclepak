<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Question extends Model
{
    public const OPTION_KEYS = ['A', 'B', 'C', 'D'];

    protected $fillable = [
        'text', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'explanation', 'category_id',
        'subject', 'topic', 'difficulty', 'source', 'year', 'tags', 'status', 'created_by_id', 'created_by_name',
        'times_answered', 'times_correct', 'created_at', 'updated_at',
    ];

    protected function casts(): array
    {
        return ['tags' => 'array', 'year' => 'integer', 'is_template_copy' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function options(): array
    {
        return ['A' => $this->option_a, 'B' => $this->option_b, 'C' => $this->option_c, 'D' => $this->option_d];
    }

    /** Text of the correct option, e.g. "Islamabad". */
    public function correctOptionText(): string
    {
        return (string) ($this->options()[$this->correct_answer] ?? '');
    }

    /** URL slug built from the question text (first ~70 characters, on one line). */
    public function slug(): string
    {
        $text = preg_replace('/\s+/', ' ', (string) $this->text);

        return Str::slug(Str::limit($text, 70, '')) ?: 'mcq';
    }

    /** Public, indexable URL of this question: /mcq/{id}/{slug}. */
    public function url(): string
    {
        return route('mcqs.show', [$this->id, $this->slug()]);
    }

    /** Clean URL of this question's topic page, e.g. /mcqs/english/synonyms. */
    public function topicUrl(): ?string
    {
        $slug = Subject::where('category_id', $this->category_id)->where('name', $this->subject)->value('slug');

        return $slug && $this->category ? route('mcqs.topic', [$this->category->slug, $slug]) : null;
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'Approved');
    }

    /** Case-insensitive match on question text, topic or tags. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }
        // Every meaningful word must appear somewhere (in any order), so "who accept islam" finds
        // "Who was the first man to accept Islam?". Filler words are ignored; if nothing else is left,
        // the whole term is matched as before.
        $words = collect(preg_split('/[^\p{L}\p{N}\']+/u', mb_strtolower($term), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn ($word) => trim($word, "'"))
            ->filter(fn ($word) => mb_strlen($word) > 1 && ! in_array($word, self::SEARCH_STOPWORDS, true))
            ->unique()->take(8)->values();
        if ($words->isEmpty()) {
            $words = collect([$term]);
        }

        foreach ($words as $word) {
            $like = '%' . addcslashes($word, '\\%_') . '%';
            $query->where(function (Builder $q) use ($like) {
                $q->where('text', 'like', $like)->orWhere('topic', 'like', $like)->orWhere('tags', 'like', $like);
            });
        }

        return $query;
    }

    /** Words too common to narrow a search. */
    private const SEARCH_STOPWORDS = [
        'a', 'an', 'the', 'of', 'to', 'in', 'on', 'at', 'for', 'by', 'and', 'or', 'is', 'are', 'was', 'were', 'be', 'been',
        'who', 'whom', 'what', 'which', 'when', 'where', 'why', 'how', 'did', 'does', 'do', 'with', 'from', 'his', 'her',
        'its', 'this', 'that', 'mcq', 'mcqs', 'question', 'questions', 'answer',
    ];

    /** Data shipped to the browser for practice/test sessions. Answers are only included when $withAnswers. */
    public function toClientArray(bool $withAnswers = true): array
    {
        $data = [
            'id' => $this->id,
            'text' => $this->text,
            'options' => $this->options(),
            'subject' => $this->subject,
            'difficulty' => $this->difficulty,
        ];
        if ($withAnswers) {
            $data['correctAnswer'] = $this->correct_answer;
            $data['explanation'] = $this->explanation;
        }

        return $data;
    }
}
