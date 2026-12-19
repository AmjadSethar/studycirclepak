<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Exam;
use App\Models\PracticeTest;
use App\Models\Question;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class UniversityAdmissionTestsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_each_university_has_its_own_page_with_bs_and_ms_tests(): void
    {
        foreach (['giki' => 'GIKI Admission Test', 'nust-net' => 'NUST Entry Test (NET)', 'fast-nu' => 'FAST-NU Admission Test', 'uet-ecat' => 'UET ECAT'] as $slug => $name) {
            $exam = Exam::where('slug', $slug)->firstOrFail();
            $tests = PracticeTest::where('exam_id', $exam->id)->get();
            $this->assertGreaterThanOrEqual(5, $tests->count(), $slug);
            $this->assertTrue($tests->contains(fn ($t) => str_contains($t->slug, '-ms-')), "$slug has an MS test");

            $this->get("/admission-tests/{$slug}")->assertOk()
                ->assertSee($name)
                ->assertSee('BS / Undergraduate Admission Tests')
                ->assertSee('MS Admission Tests')
                ->assertSee('Other University Admission Tests')
                ->assertDontSee('Open Jobs');
        }

        $this->get('/admission-tests/giki')->assertSee('GIKI BS Engineering &amp; Computing Full Mock', false)
            ->assertSee('GIKI MS General Admission Test Mock')
            ->assertSee(url('/admission-tests/nust-net'));
    }

    public function test_mocks_follow_the_published_patterns(): void
    {
        $patterns = [
            'giki-bs-engineering-computing-mock' => [120, ['english' => 20, 'mathematics' => 30, 'physics' => 30]],
            'nust-net-engineering-full-mock' => [180, ['analytical-reasoning' => 10, 'chemistry' => 30, 'english' => 20, 'mathematics' => 80, 'physics' => 60]],
            'fast-bs-computing-engineering-mock' => [120, ['analytical-reasoning' => 20, 'english' => 10, 'mathematics' => 70]],
            'uet-ecat-pre-engineering-mock' => [100, ['chemistry' => 30, 'english' => 10, 'mathematics' => 30, 'physics' => 30]],
        ];
        foreach ($patterns as $slug => [$minutes, $mix]) {
            $test = PracticeTest::where('slug', $slug)->firstOrFail();
            $this->assertSame($minutes, $test->duration_minutes, $slug);
            $actual = $test->sections()->mapWithKeys(fn ($s) => [$s['category']->slug => $s['count']])->all();
            ksort($actual);
            $this->assertSame($mix, $actual, $slug);
        }
    }

    public function test_the_ecat_mock_draws_100_questions_from_the_right_banks(): void
    {
        $response = $this->get('/tests/uet-ecat-pre-engineering-mock/take')->assertOk();
        $ids = collect($response->viewData('questions'))->pluck('id');
        $this->assertCount(100, $ids->unique());

        $slugById = Category::pluck('slug', 'id');
        $counts = Question::whereIn('id', $ids)->pluck('category_id')->map(fn ($id) => $slugById[$id])->countBy()->all();
        ksort($counts);
        $this->assertSame(['chemistry' => 30, 'english' => 10, 'mathematics' => 30, 'physics' => 30], $counts);
    }

    public function test_combined_university_page_links_to_each_university(): void
    {
        $response = $this->get('/admission-tests/university-entry-tests')->assertOk()->assertSee('NTS NAT');
        foreach (['giki', 'nust-net', 'fast-nu', 'uet-ecat'] as $slug) {
            $response->assertSee(url("/admission-tests/{$slug}"));
        }
    }

    public function test_old_jobs_urls_redirect_to_admission_test_pages(): void
    {
        $this->get('/jobs/giki')->assertStatus(301)->assertRedirect(url('/admission-tests/giki'));
        $this->get('/jobs/university-entry-tests')->assertStatus(301)->assertRedirect(url('/admission-tests/university-entry-tests'));
        $this->get('/admission-tests/css')->assertStatus(301)->assertRedirect(url('/exams/css'));
        $this->get('/jobs/css')->assertStatus(301)->assertRedirect(url('/exams/css'));
        $this->get('/exams/css')->assertOk();

        $this->get('/exams')->assertOk()->assertSee(url('/admission-tests/giki'))->assertDontSee(url('/exams/giki').'"', false);
        $this->get('/sitemap.xml')->assertOk();
    }

    public function test_university_mocks_draw_half_of_each_section_from_their_own_questions(): void
    {
        foreach (['giki-bs-engineering-computing-mock' => ['exam-giki', 80], 'nust-net-engineering-full-mock' => ['exam-nust-net', 200],
            'fast-bs-computing-engineering-mock' => ['exam-fast-nu', 100], 'uet-ecat-pre-engineering-mock' => ['exam-uet-ecat', 100],
            'giki-bs-management-sciences-mock' => ['exam-giki-management', 80]] as $slug => [$tag, $total]) {
            $ids = collect($this->get("/tests/{$slug}/take")->assertOk()->viewData('questions'))->pluck('id');
            $this->assertCount($total, $ids->unique(), $slug);
            $tagged = Question::whereIn('id', $ids)->where('tags', 'like', '%"' . $tag . '"%')->count();
            $this->assertGreaterThanOrEqual(intdiv($total, 2) - 10, $tagged, $slug);
        }
    }
}
