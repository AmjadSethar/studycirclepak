<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Admin → Jobs: post, edit, close and delete job advertisements. */
class JobPostingController extends Controller
{
    public function index(Request $request)
    {
        $filter = in_array($request->query('show'), ['open', 'closed'], true) ? $request->query('show') : 'all';
        $postings = JobPosting::with('exam')
            ->when($filter === 'open', fn ($q) => $q->open())
            ->when($filter === 'closed', fn ($q) => $q->closed())
            ->orderByDesc('posted_on')->orderByDesc('id')
            ->paginate(25)->withQueryString();

        return view('admin.jobs', [
            'postings' => $postings,
            'filter' => $filter,
            'counts' => ['all' => JobPosting::count(), 'open' => JobPosting::open()->count(), 'closed' => JobPosting::closed()->count()],
            'exams' => Exam::withCount('jobPostings')->orderBy('name')->get(),
        ]);
    }

    private function validated(Request $request, ?JobPosting $posting = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:191', CategoryController::SLUG_RULE, Rule::unique('job_postings', 'slug')->ignore($posting?->id)],
            'exam_id' => ['nullable', 'integer', Rule::exists('exams', 'id')],
            'testing_agency' => ['nullable', 'string', 'max:100'],
            'posts' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'pay_scale' => ['nullable', 'string', 'max:100'],
            'qualification' => ['nullable', 'string', 'max:500'],
            'age_limit' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'posted_on' => ['required', 'date'],
            'last_date' => ['nullable', 'date', 'after_or_equal:posted_on'],
            'apply_url' => ['nullable', 'url:http,https', 'max:500'],
            'advertisement_url' => ['nullable', 'url:http,https', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'status' => ['required', Rule::in(['Open', 'Closed'])],
        ], [
            'slug.regex' => 'Slug must be lowercase, letters/numbers and hyphens only.',
            'slug.unique' => 'That slug is already in use.',
            'last_date.after_or_equal' => 'The last date cannot be before the posting date.',
            'apply_url.url' => 'The apply link must be a full web address starting with http:// or https://.',
            'advertisement_url.url' => 'The advertisement link must be a full web address starting with http:// or https://.',
        ]);

        $data['slug'] = ($data['slug'] ?? null) ?: $this->uniqueSlug($data['title'] . ' ' . $data['organization'], $posting?->id);

        return $data;
    }

    private function uniqueSlug(string $text, ?int $ignoreId): string
    {
        $base = Str::limit(Str::slug($text), 150, '') ?: 'job';
        $slug = $base;
        for ($i = 2; JobPosting::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }

    public function store(Request $request)
    {
        $posting = JobPosting::create($this->validated($request));

        return back()->with('toast', ["Job \"{$posting->title}\" posted.", 'success']);
    }

    public function update(Request $request, JobPosting $posting)
    {
        $posting->update($this->validated($request, $posting));

        return back()->with('toast', ["Job \"{$posting->title}\" updated.", 'success']);
    }

    public function destroy(JobPosting $posting)
    {
        $posting->delete();

        return back()->with('toast', ["Job \"{$posting->title}\" deleted.", 'success']);
    }

    public function toggle(JobPosting $posting)
    {
        $posting->update(['status' => $posting->status === 'Open' ? 'Closed' : 'Open']);

        if ($posting->status === 'Open' && ! $posting->isOpen()) {
            return back()->with('toast', ["\"{$posting->title}\" is still closed because its last date has passed. Edit it and extend the last date to reopen.", 'info']);
        }

        return back()->with('toast', ["\"{$posting->title}\" marked as " . strtolower($posting->status) . '.', 'success']);
    }
}
