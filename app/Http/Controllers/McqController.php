<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Exam;
use App\Models\PracticeTest;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\Request;

class McqController extends Controller
{
    public function index(Request $request, ?string $categorySlug = null)
    {
        $categories = Category::coreFirst(Category::with('subjects')->orderBy('name')->get());
        $activeCategory = $categorySlug ? $categories->firstWhere('slug', $categorySlug) : null;
        if ($categorySlug && ! $activeCategory) {
            abort(404);
        }

        $subject = (string) $request->query('subject', '');
        $difficulty = in_array($request->query('difficulty'), ['Easy', 'Medium', 'Hard'], true) ? $request->query('difficulty') : 'All';
        $search = trim((string) $request->query('q', ''));

        // Old-style topic links (?subject=Synonyms with no other filters) move permanently to the clean topic URL.
        if ($activeCategory && $subject !== '' && $search === '' && $difficulty === 'All') {
            $topic = $activeCategory->subjects->firstWhere('name', $subject);
            if ($topic) {
                return redirect()->route('mcqs.topic', [$activeCategory->slug, $topic->slug], 301);
            }
        }

        $questions = Question::approved()
            ->with('category')
            ->when($activeCategory, fn ($q) => $q->where('category_id', $activeCategory->id))
            ->when($activeCategory && $subject !== '', fn ($q) => $q->where('subject', $subject))
            ->when($difficulty !== 'All', fn ($q) => $q->where('difficulty', $difficulty))
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();
        if ($questions->isEmpty() && $questions->currentPage() > 1) {
            abort(404); // out-of-range pages are thin duplicates
        }

        return view('public.mcqs', compact('categories', 'activeCategory', 'subject', 'difficulty', 'search', 'questions'));
    }

    /** /current-affairs/{pakistan|world}: one section's topics plus its newest questions, 20 per page. */
    public function currentAffairs(string $section)
    {
        $config = Category::CURRENT_AFFAIRS_SECTIONS[$section] ?? abort(404);
        $category = Category::where('slug', 'current-affairs')->firstOrFail();
        $counts = Question::approved()->where('category_id', $category->id)->whereIn('subject', $config['topics'])
            ->selectRaw('subject, count(*) as total')->groupBy('subject')->pluck('total', 'subject');
        $topics = Subject::where('category_id', $category->id)->whereIn('name', $config['topics'])->get()
            ->sortBy(fn ($s) => array_search($s->name, $config['topics'], true))->values()
            ->each(fn ($s) => $s->setAttribute('total', (int) ($counts[$s->name] ?? 0)));
        $questions = Question::approved()->with('category')->where('category_id', $category->id)
            ->whereIn('subject', $config['topics'])->orderByDesc('id')->paginate(self::TOPIC_PER_PAGE);
        $other = collect(Category::CURRENT_AFFAIRS_SECTIONS)->except($section);

        return view('public.current-affairs', compact('section', 'config', 'category', 'topics', 'questions', 'other'));
    }

    /** Topic page: /mcqs/{category}/{topic} — every approved question in one topic, 20 per page. */
    public function topic(string $categorySlug, string $topicSlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        $topic = Subject::where('category_id', $category->id)->where('slug', $topicSlug)->firstOrFail();

        $questions = $topic->questions()->with('category')->orderBy('id')->paginate(self::TOPIC_PER_PAGE);
        if ($questions->isEmpty() && $questions->currentPage() > 1) {
            abort(404);
        }
        $siblings = $category->subjects()->get()->reject(fn ($s) => $s->id === $topic->id);

        return view('public.mcq-topic', compact('category', 'topic', 'questions', 'siblings'));
    }

    /** Single-question page: /mcq/{id}/{slug}. A wrong or missing slug redirects to the canonical URL. */
    public function show(int $id, ?string $slug = null)
    {
        $question = Question::approved()->with('category')->find($id);
        if (! $question) {
            // A retired duplicate keeps its row (status Rejected): send its old URL to the copy that was kept.
            $retired = Question::find($id);
            $kept = $retired ? Question::approved()->where('text', $retired->text)->orderBy('id')->first() : null;
            abort_unless($kept, 404);

            return redirect()->to($kept->url(), 301);
        }
        if ($slug !== $question->slug()) {
            return redirect()->to($question->url(), 301);
        }

        $topic = Subject::where('category_id', $question->category_id)->where('name', $question->subject)->first();
        $sameTopic = Question::approved()->where('category_id', $question->category_id)->where('subject', $question->subject);
        $previous = (clone $sameTopic)->where('id', '<', $question->id)->orderByDesc('id')->first();
        $next = (clone $sameTopic)->where('id', '>', $question->id)->orderBy('id')->first();
        $related = (clone $sameTopic)->where('id', '>', $question->id)->orderBy('id')->skip(1)->take(8)->get();
        if ($related->count() < 8) {
            $related = $related->concat((clone $sameTopic)->where('id', '<', $question->id)->orderByDesc('id')->skip(1)->take(8 - $related->count())->get());
        }

        // Position within its topic, so the topic link can jump to the right page.
        $topicPage = (int) ceil(((clone $sameTopic)->where('id', '<=', $question->id)->count()) / self::TOPIC_PER_PAGE);

        // Some stems repeat with different options ("Which word is spelled correctly?"); those titles need the options to be unique.
        $sharedStem = Question::approved()->where('text', $question->text)->where('id', '!=', $question->id)->exists();

        return view('public.mcq-show', compact('question', 'topic', 'previous', 'next', 'related', 'topicPage', 'sharedStem'));
    }

    public const TOPIC_PER_PAGE = 20;

    public function search(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $results = ['questions' => collect(), 'categories' => collect(), 'exams' => collect(), 'tests' => collect()];

        if ($query !== '') {
            $like = '%' . addcslashes($query, '\\%_') . '%';
            $results = [
                'categories' => Category::withCount(['approvedQuestions as question_count', 'tests as test_count'])
                    ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('description', 'like', $like))->orderBy('name')->get(),
                'exams' => Exam::where(fn ($q) => $q->where('name', 'like', $like)->orWhere('organization', 'like', $like))->orderBy('name')->get(),
                'tests' => PracticeTest::with('category')->where('title', 'like', $like)->orderBy('title')->take(8)->get(),
                'questions' => $this->rankedQuestions($query, $like),
            ];
        }

        $total = collect($results)->sum(fn ($items) => $items->count());

        return view('public.search', compact('query', 'results', 'total'));
    }

    /** Results shown while typing in a search box (see app.js): a few subjects, exams and questions, as JSON. */
    public function suggest(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        if (mb_strlen($query) < 2) {
            return response()->json(['categories' => [], 'exams' => [], 'questions' => []]);
        }
        $like = '%' . addcslashes($query, '\\%_') . '%';

        return response()->json([
            'categories' => Category::where('name', 'like', $like)->orderBy('name')->take(3)->get()
                ->map(fn (Category $c) => ['title' => $c->name, 'url' => route('mcqs', $c->slug)]),
            'exams' => Exam::where(fn ($q) => $q->where('name', 'like', $like)->orWhere('organization', 'like', $like))->orderBy('name')->take(3)->get()
                ->map(fn (Exam $e) => ['title' => $e->name, 'url' => $e->url()]),
            'questions' => $this->rankedQuestions($query, $like, 6)
                ->map(fn (Question $q) => ['title' => $q->text, 'url' => $q->url(), 'meta' => $q->category?->name]),
        ]);
    }

    /**
     * Questions containing the exact phrase come first, then those whose text contains the most of the typed words
     * (filler words like "who" included, so "who accept islam" prefers "Who was ... to accept Islam?"), shortest first.
     */
    private function rankedQuestions(string $query, string $like, int $limit = 20)
    {
        $words = array_slice(array_values(array_unique(preg_split('/[^\p{L}\p{N}\']+/u', strtolower($query), -1, PREG_SPLIT_NO_EMPTY))), 0, 8);
        $score = implode(' + ', array_fill(0, count($words), '(text LIKE ?)')) ?: '0';
        $bindings = array_map(fn ($word) => '%' . addcslashes($word, '\\%_') . '%', $words);

        return Question::approved()->with('category')->search($query)
            ->orderByRaw('CASE WHEN text LIKE ? THEN 0 ELSE 1 END', [$like])
            ->orderByRaw("({$score}) DESC", $bindings)
            ->orderByRaw('CHAR_LENGTH(text)')
            ->take($limit)->get();
    }
}
