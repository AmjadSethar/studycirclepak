<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\McqController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PracticeController;
use App\Http\Controllers\QuestionReportController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

// ---------- Public ----------
Route::get('/', HomeController::class)->name('home');
Route::get('/mcqs/{categorySlug?}', [McqController::class, 'index'])->name('mcqs');
Route::get('/mcqs/{categorySlug}/{topicSlug}', [McqController::class, 'topic'])->name('mcqs.topic');
Route::get('/mcq/{id}/{slug?}', [McqController::class, 'show'])->whereNumber('id')->name('mcqs.show');
Route::get('/current-affairs/{section}', [McqController::class, 'currentAffairs'])->whereIn('section', ['pakistan', 'world'])->name('current-affairs');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/sitemaps/{name}.xml', [SitemapController::class, 'show'])->where('name', 'pages|topics|questions-\d+')->name('sitemap.part');
Route::get('/search', [McqController::class, 'search'])->name('search');
Route::get('/search/suggest', [McqController::class, 'suggest'])->middleware('throttle:120,1')->name('search.suggest');
Route::get('/categories', [CatalogController::class, 'categories'])->name('categories');
Route::get('/quizzes', [CatalogController::class, 'quizzes'])->name('quizzes');
Route::get('/practice-tests', [CatalogController::class, 'practiceTests'])->name('practice-tests');
Route::get('/mock-tests', [CatalogController::class, 'mockTests'])->name('mock-tests');
Route::get('/assessments', [CatalogController::class, 'assessments'])->name('assessments');
Route::get('/jobs', [CatalogController::class, 'jobs'])->name('jobs');
Route::get('/exams', [CatalogController::class, 'exams'])->name('exams');
Route::get('/exams/{slug}', [CatalogController::class, 'examDetail'])->name('exams.show');
// Exam pages used to live under /jobs/{slug}.
Route::get('/jobs/{slug}', [CatalogController::class, 'legacyExam']);
Route::get('/admission-tests/{slug}', [CatalogController::class, 'admissionTest'])->name('admissions.show');
Route::get('/job/{posting:slug}', [CatalogController::class, 'jobPosting'])->name('jobs.posting');
Route::get('/leaderboard', [CatalogController::class, 'leaderboard'])->name('leaderboard');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->middleware('throttle:5,10')->name('contact.send');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/law-preparation', [PageController::class, 'law'])->name('law');
Route::get('/hat-preparation', [PageController::class, 'hat'])->name('hat');
Route::get('/gre-preparation', [PageController::class, 'gre'])->name('gre');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');

// ---------- Practice & tests (open to guests, like the original) ----------
Route::get('/practice', [PracticeController::class, 'setup'])->name('practice');
Route::get('/practice/session', [PracticeController::class, 'session'])->name('practice.session');
Route::get('/tests/{slug}', [PracticeController::class, 'testDetail'])->name('tests.show');
Route::get('/tests/{slug}/practice', [PracticeController::class, 'practiceTest'])->name('tests.practice');
Route::get('/tests/{slug}/take', [PracticeController::class, 'take'])->name('tests.take');
Route::post('/tests/submit', [PracticeController::class, 'submit'])->middleware('throttle:30,15')->name('tests.submit');
Route::get('/results/{result}', [PracticeController::class, 'result'])->name('results.show');

Route::post('/bookmarks/{question}', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');
Route::post('/questions/{question}/report', [QuestionReportController::class, 'store'])->middleware('throttle:10,10')->name('questions.report');

// ---------- Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,15');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:20,15');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgot'])->middleware('throttle:20,15')->name('password.email');
    Route::get('/reset-password', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->middleware('throttle:20,15')->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Member area ----------
Route::middleware('auth')->group(function () {
    Route::get('/submit-question', [SubmissionController::class, 'create'])->name('submit-question');
    Route::post('/submit-question', [SubmissionController::class, 'store'])->middleware('throttle:20,15')->name('submit-question.store');

    Route::prefix('dashboard')->name('dashboard')->controller(DashboardController::class)->group(function () {
        Route::get('/', 'index')->name('');
        Route::get('/practice', 'practice')->name('.practice');
        Route::get('/continue', 'continue')->name('.continue');
        Route::get('/saved', 'saved')->name('.saved');
        Route::get('/mock-tests', 'mockTests')->name('.mock-tests');
        Route::get('/practice-tests', 'practiceTests')->name('.practice-tests');
        Route::get('/history', 'history')->name('.history');
        Route::get('/performance', 'performance')->name('.performance');
        Route::get('/weak-areas', 'weakAreas')->name('.weak-areas');
        Route::get('/achievements', 'achievements')->name('.achievements');
        Route::get('/leaderboard', 'leaderboard')->name('.leaderboard');
        Route::get('/profile', 'profile')->name('.profile');
        Route::put('/profile', 'updateProfile')->name('.profile.update');
        Route::get('/settings', 'settings')->name('.settings');
        Route::put('/settings/password', 'updatePassword')->name('.password.update');
        Route::delete('/settings/account', 'destroy')->name('.account.destroy');
    });
});

// ---------- Staff (admins + moderators): review queues ----------
Route::middleware(['auth', 'staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/submissions', [Admin\SubmissionController::class, 'index'])->name('submissions');
    Route::get('/review', [Admin\SubmissionController::class, 'review'])->name('review');
    Route::patch('/submissions/{submission}', [Admin\SubmissionController::class, 'update'])->name('submissions.update');
    Route::get('/reported-questions', [Admin\FlagController::class, 'index'])->name('flags');
    Route::patch('/reported-questions/{report}', [Admin\FlagController::class, 'update'])->name('flags.update');
});

// ---------- Admin ----------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::get('/questions', [Admin\QuestionController::class, 'index'])->name('questions');
    Route::get('/questions/import', [Admin\QuestionController::class, 'importForm'])->name('questions.import');
    Route::post('/questions/import', [Admin\QuestionController::class, 'import'])->name('questions.import.store');
    Route::get('/questions/import/template', [Admin\QuestionController::class, 'template'])->name('questions.import.template');
    Route::post('/questions/bulk', [Admin\QuestionController::class, 'bulk'])->name('questions.bulk');
    Route::post('/questions', [Admin\QuestionController::class, 'store'])->name('questions.store');
    Route::put('/questions/{question}', [Admin\QuestionController::class, 'update'])->name('questions.update');

    Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('subjects', Admin\SubjectController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('exams', Admin\ExamController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('assessments', Admin\AssessmentController::class)->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['assessments' => 'test']);

    Route::get('/jobs', [Admin\JobPostingController::class, 'index'])->name('jobs');
    Route::post('/jobs', [Admin\JobPostingController::class, 'store'])->name('jobs.store');
    Route::put('/jobs/{posting}', [Admin\JobPostingController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{posting}', [Admin\JobPostingController::class, 'destroy'])->name('jobs.destroy');
    Route::patch('/jobs/{posting}/toggle', [Admin\JobPostingController::class, 'toggle'])->name('jobs.toggle');
    Route::patch('/exam-groups/{exam}/toggle', [Admin\ExamController::class, 'toggleStatus'])->name('exams.toggle');

    Route::get('/mcq-images', [Admin\McqImageController::class, 'index'])->name('mcq-images');
    Route::get('/mcq-videos', [Admin\McqImageController::class, 'videos'])->name('mcq-videos');

    Route::get('/messages', [Admin\ContactMessageController::class, 'index'])->name('messages');
    Route::patch('/messages/{message}', [Admin\ContactMessageController::class, 'update'])->name('messages.update');
    Route::delete('/messages/{message}', [Admin\ContactMessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users');
    Route::patch('/users/{user}/toggle', [Admin\UserController::class, 'toggleStatus'])->name('users.toggle');
    Route::get('/memberships', [Admin\UserController::class, 'memberships'])->name('memberships');
    Route::get('/payments', [Admin\UserController::class, 'payments'])->name('payments');

    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports');
    Route::get('/reports/export', [Admin\ReportController::class, 'export'])->name('reports.export');

    Route::get('/settings', [Admin\SettingsController::class, 'edit'])->name('settings');
    Route::put('/settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
});

Route::fallback(fn () => response()->view('errors.404', [], 404));
