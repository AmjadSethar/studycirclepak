<?php

namespace Tests\Feature;

use App\Models\PracticeTest;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardHomeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dashboard_shows_top_categories_exam_groups_and_newest_tests(): void
    {
        $user = User::create(['name' => 'Dash User', 'email' => 'dash-'.uniqid().'@example.test', 'password' => 'secret-pass-1'])->fresh();
        $html = $this->actingAs($user)->get('/dashboard')->assertOk()->getContent();

        // One row of subjects, core subjects first like the home page.
        $this->assertStringContainsString('Practice by Subject', $html);
        $this->assertLessThan(strpos($html, '>Mathematics<'), strpos($html, '>General Knowledge<'));
        $this->assertLessThan(strpos($html, 'Questions Attempted'), strpos($html, 'Practice by Subject'));

        // Exam groups, including the newer HAT, GRE and law sets.
        $this->assertStringContainsString('Prepare by Exam', $html);
        foreach (['hat' => route('hat'), 'gre' => route('gre'), 'law-tests' => route('law'), 'css' => route('jobs.show', 'css')] as $href) {
            $this->assertStringContainsString('href="'.$href.'"', $html);
        }

        // "New Tests" lists the most recently added test.
        $newest = PracticeTest::orderByDesc('id')->first();
        $this->assertStringContainsString(route('tests.show', $newest->slug), $html);
    }
}
