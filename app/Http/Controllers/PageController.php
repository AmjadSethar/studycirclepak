<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function about()
    {
        return view('public.about');
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        // Saved first so the message is never lost, even if the email below fails.
        ContactMessage::create($data + ['user_id' => $request->user()?->id, 'ip_address' => $request->ip()]);

        try {
            Mail::raw("From: {$data['name']} <{$data['email']}>\n\n{$data['message']}", function ($mail) use ($data) {
                $mail->to(SiteSetting::current()->support_email)->replyTo($data['email'], $data['name'])->subject('[Contact] ' . $data['subject']);
            });
        } catch (\Throwable $e) {
            Log::error('Contact form mail failed: ' . $e->getMessage(), $data);
        }

        return back()->with('toast', ["Message sent — we'll get back to you within 24 hours.", 'success']);
    }

    /** LAT / Law-GAT preparation hub. */
    public function law()
    {
        $category = \App\Models\Category::with('subjects')->where('slug', 'law')->first();
        $subjectCounts = $category
            ? \App\Models\Question::approved()->where('category_id', $category->id)
                ->selectRaw('subject, count(*) as n')->groupBy('subject')->pluck('n', 'subject')
            : collect();

        return view('public.law', [
            'category' => $category,
            'subjectCounts' => $subjectCounts,
            // Everything attached to the LAT / Law-GAT exam (the LAT mock lives in the general categories) plus any other law tests.
            'tests' => \App\Models\PracticeTest::with('category')
                ->where(fn ($q) => $q->whereHas('exam', fn ($e) => $e->where('slug', 'law-tests'))
                    ->when($category, fn ($q) => $q->orWhere('category_id', $category->id)))
                ->orderByRaw("kind = 'Mock' desc")->orderByDesc('question_count')->get(),
        ]);
    }

    /** HAT (HEC Aptitude Test) preparation hub, for MS/MPhil and PhD admission. */
    public function hat()
    {
        $exam = \App\Models\Exam::where('slug', 'hat')->first();
        $sections = ['english' => 'English', 'verbal-reasoning' => 'Verbal Reasoning', 'analytical-reasoning' => 'Analytical Reasoning', 'mathematics' => 'Quantitative'];
        $categoryIds = \App\Models\Category::whereIn('slug', array_keys($sections))->pluck('slug', 'id');
        $hatQuestions = fn () => \App\Models\Question::approved()->whereJsonContains('tags', 'exam-hat')->whereIn('category_id', $categoryIds->keys());

        return view('public.hat', [
            'exam' => $exam,
            'questionCounts' => $hatQuestions()->selectRaw('category_id, count(*) as n')->groupBy('category_id')->pluck('n', 'category_id')
                ->mapWithKeys(fn ($n, $id) => [$categoryIds[$id] => (int) $n]),
            // A few sample HAT MCQs per section, each linking to its own page with the answer and explanation.
            'samples' => collect($sections)->map(fn ($label, $slug) => $hatQuestions()
                ->where('category_id', $categoryIds->search($slug))->whereJsonContains('tags', 'batch-2026-12-hat1')
                ->orderBy('id')->take(5)->get(['id', 'text'])),
            'sectionLabels' => $sections,
            'tests' => $exam
                ? \App\Models\PracticeTest::with('category')->where('exam_id', $exam->id)
                    ->orderByRaw("kind = 'Mock' desc")->orderBy('slug')->get()
                : collect(),
        ]);
    }

    public function faq()
    {
        return view('public.faq');
    }

    public function privacy()
    {
        return view('public.privacy');
    }

    public function terms()
    {
        return view('public.terms');
    }
}
