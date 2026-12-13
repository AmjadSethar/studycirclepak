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
        foreach (['hat' => route('hat'), 'gre' => route('gre'), 'law-tests' => route('law'), 'css' => route('jobs.show', 'css')] as $href) {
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
}
