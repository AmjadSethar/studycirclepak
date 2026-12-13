<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Exam;
use App\Models\TestResult;
use App\Models\User;
use App\Services\StudyStats;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    /** Exam groups with their own test sets, shown under "Prepare by Exam" on the dashboard. */
    public const EXAM_GROUPS = ['css', 'fpsc', 'pms', 'nts', 'spsc', 'hat', 'gre', 'law-tests'];

    public function index(Request $request)
    {
        $user = $request->user();

        return view('dashboard.index', StudyStats::dashboard($user) + [
            'badges' => StudyStats::badges($user)->take(4),
            'examGroups' => Exam::whereIn('slug', self::EXAM_GROUPS)->withCount('tests')->get()
                ->sortBy(fn ($exam) => array_search($exam->slug, self::EXAM_GROUPS, true))->values(),
        ]);
    }

    public function practice()
    {
        // Core exam subjects first (home-page order), then the rest alphabetically.
        [$core, $more] = Category::coreFirst(Category::orderBy('name')->get())
            ->partition(fn ($c) => in_array($c->slug, Category::CORE, true));

        return view('dashboard.practice', ['coreCategories' => $core->values(), 'moreCategories' => $more->values()]);
    }

    public function continue(Request $request)
    {
        return view('dashboard.continue', StudyStats::dashboard($request->user()));
    }

    public function saved(Request $request)
    {
        $questions = $request->user()->bookmarkedQuestions()->where('questions.status', 'Approved')->with('category')->orderByPivot('created_at', 'desc')->get();

        return view('dashboard.saved', ['questions' => $questions]);
    }

    public function mockTests(Request $request)
    {
        return $this->testsPage($request, 'Mock', 'dashboard.mock-tests', 'Exam simulation', 'Mock Tests',
            'Realistic, timed tests modeled closely on real recruitment exam papers.');
    }

    public function practiceTests(Request $request)
    {
        return $this->testsPage($request, 'Practice', 'dashboard.practice-tests', 'Section practice', 'Practice Tests',
            'Shorter tests on one section or topic: HAT, GRE, CSS, NTS and more.');
    }

    private function testsPage(Request $request, string $kind, string $route, string $eyebrow, string $title, string $description)
    {
        return view('dashboard.tests', [
            'tests' => CatalogController::filteredTests($request, $kind),
            'categories' => Category::orderBy('name')->get(),
            // Exam sets with their own tests (CSS ... HAT, GRE, Law), as quick filters above the grid.
            'exams' => Exam::whereIn('slug', self::EXAM_GROUPS)->whereHas('tests', fn ($q) => $q->where('kind', $kind))->get()
                ->sortBy(fn ($exam) => array_search($exam->slug, self::EXAM_GROUPS, true))->values(),
            'route' => $route,
            'eyebrow' => $eyebrow,
            'title' => $title,
            'description' => $description,
            'noun' => $kind === 'Mock' ? 'mocks' : 'practice',
        ]);
    }

    public function history(Request $request)
    {
        return view('dashboard.history', [
            'history' => TestResult::where('user_id', $request->user()->id)->orderByDesc('taken_at')->get(),
        ]);
    }

    public function performance(Request $request)
    {
        return view('dashboard.performance', StudyStats::performance($request->user()));
    }

    public function weakAreas(Request $request)
    {
        $perf = StudyStats::performance($request->user());
        $weak = collect($perf['subjectBreakdown'])->whereIn('subject', $perf['weakAreas'])->sortBy('accuracy')->values();

        return view('dashboard.weak-areas', ['weakSubjects' => $weak]);
    }

    public function achievements(Request $request)
    {
        return view('dashboard.achievements', ['badges' => StudyStats::badges($request->user())]);
    }

    public function leaderboard(Request $request)
    {
        return view('dashboard.leaderboard', CatalogController::leaderboardData($request));
    }

    public function profile(Request $request)
    {
        return view('dashboard.profile', ['stats' => StudyStats::userStats($request->user())]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $emailChanged = $request->input('email') !== $user->email;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', function ($attr, $value, $fail) use ($user) {
                if (User::emailTaken($value, $user->id)) {
                    $fail('That email is already in use.');
                }
            }],
            // The email is the account-recovery address, so changing it needs the password.
            'current_password' => [Rule::requiredIf($emailChanged), 'nullable', 'string'],
        ], ['email.unique' => 'That email is already in use.', 'current_password.required' => 'Enter your current password to change your email.']);
        if ($emailChanged && ! Hash::check($data['current_password'], $user->password)) {
            return back()->withInput($request->except('current_password'))->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['name' => trim($data['name']), 'email' => $data['email']]);

        return back()->with('toast', ['Profile updated.', 'success']);
    }

    public function settings()
    {
        return view('dashboard.settings');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', AuthController::passwordRule()],
        ]);

        $user = $request->user();
        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }
        $user->update(['password' => $data['new_password']]);

        return back()->with('toast', ['Password updated.', 'success']);
    }

    /** Deletes the account (password required). Results, bookmarks and submissions cascade; authored questions and payment records are kept. */
    public function destroy(Request $request)
    {
        $user = $request->user();
        $request->validate(['password' => ['required', 'string']], ['password.required' => 'Enter your password to delete your account.']);
        if (! Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors(['password' => 'Password is incorrect — your account was not deleted.']);
        }
        if ($user->isAdmin() && User::where('role', 'Admin')->where('status', 'Active')->count() <= 1) {
            return back()->withErrors(['password' => 'You are the only active admin. Make another user an admin before deleting this account.']);
        }
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('toast', ["Account deleted. We're sorry to see you go.", 'info']);
    }
}
