<?php

namespace Tests\Feature;

use App\Models\PracticeTest;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardHomeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dashboard_shows_exam_groups_and_newest_tests(): void
    {
        $user = User::create(['name' => 'Dash User', 'email' => 'dash-'.uniqid().'@example.test', 'password' => 'secret-pass-1'])->fresh();
        $html = $this->actingAs($user)->get('/dashboard')->assertOk()->getContent();

        // Exam groups, including the newer HAT, GRE and law sets.
        $this->assertStringContainsString('Prepare by Exam', $html);
        foreach (['hat' => route('hat'), 'gre' => route('gre'), 'law-tests' => route('law'), 'css' => route('exams.show', 'css')] as $href) {
            $this->assertStringContainsString('href="'.$href.'"', $html);
        }

        // "New Tests" lists the most recently added test.
        $newest = PracticeTest::orderByDesc('id')->first();
        $this->assertStringContainsString(route('tests.show', $newest->slug), $html);
    }

    public function test_my_practice_lists_core_subjects_first(): void
    {
        $user = User::create(['name' => 'Practice User', 'email' => 'prac-'.uniqid().'@example.test', 'password' => 'secret-pass-1'])->fresh();
        $html = $this->actingAs($user)->get('/dashboard/practice')->assertOk()->getContent();

        $core = strpos($html, 'Core Subjects');
        $more = strpos($html, 'More Subjects');
        $this->assertNotFalse($core);
        $this->assertNotFalse($more);
        // Core subjects sit in the first group, in home-page order; others follow under More Subjects.
        $this->assertLessThan(strpos($html, '>English<'), strpos($html, '>General Knowledge<'));
        $this->assertGreaterThan($core, strpos($html, '>General Knowledge<'));
        $this->assertLessThan($more, strpos($html, '>Law<'));
        $this->assertGreaterThan($more, strpos($html, '>Accounting<'));
    }

    public function test_dashboard_mock_tests_can_be_filtered_by_exam(): void
    {
        $user = User::create(['name' => 'Mock User', 'email' => 'mock-'.uniqid().'@example.test', 'password' => 'secret-pass-1'])->fresh();

        $all = $this->actingAs($user)->get('/dashboard/mock-tests')->assertOk()->getContent();
        foreach (['hat', 'gre'] as $slug) {
            $this->assertStringContainsString(route('dashboard.mock-tests', ['exam' => $slug]), $all);
        }

        foreach (['hat' => 4, 'gre' => 3] as $slug => $mocks) {
            $html = $this->actingAs($user)->get('/dashboard/mock-tests?exam='.$slug)->assertOk()->getContent();
            $this->assertSame($mocks, substr_count($html, 'Start Test'), "$slug mocks");
            foreach (PracticeTest::where('kind', 'Mock')->whereHas('exam', fn ($q) => $q->where('slug', $slug))->pluck('slug') as $test) {
                $this->assertStringContainsString(route('tests.show', $test), $html);
            }
        }
    }

    public function test_dashboard_practice_tests_page_lists_exam_practice_sets(): void
    {
        $user = User::create(['name' => 'Practice Tests User', 'email' => 'ptests-'.uniqid().'@example.test', 'password' => 'secret-pass-1'])->fresh();

        $all = $this->actingAs($user)->get('/dashboard/practice-tests')->assertOk()->getContent();
        $this->assertStringContainsString(route('dashboard.practice-tests'), $all); // sidebar link
        $this->assertStringNotContainsString('Mock Test</span>', $all);
        $this->assertStringContainsString('>Law practice</a>', $all);

        foreach (['hat' => 3, 'gre' => 2, 'law-tests' => 3] as $slug => $count) {
            $this->assertStringContainsString(route('dashboard.practice-tests', ['exam' => $slug]), $all);
            $html = $this->actingAs($user)->get('/dashboard/practice-tests?exam='.$slug)->assertOk()->getContent();
            $this->assertSame($count, substr_count($html, 'Start Test'), "$slug practice tests");
        }
    }
}
