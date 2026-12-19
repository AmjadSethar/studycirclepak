<?php

namespace Tests\Feature;

use App\Models\Exam;
use Tests\TestCase;

/** Competitive and aptitude exams (CSS, PMS, HAT, GRE, law tests) show preparation only; recruitment groups list jobs. */
class ExamJobsSectionTest extends TestCase
{
    public function test_exams_without_job_ads_hide_the_jobs_section(): void
    {
        foreach (Exam::NO_JOBS_SLUGS as $slug) {
            $exam = Exam::where('slug', $slug)->firstOrFail();
            $this->get($exam->url())->assertOk()
                ->assertDontSee('Open Jobs')
                ->assertDontSee("Latest {$exam->name} Jobs");
        }
    }

    public function test_recruitment_groups_still_list_jobs(): void
    {
        $exam = Exam::where('slug', 'fpsc')->firstOrFail();
        $this->get($exam->url())->assertOk()->assertSee('Open Jobs')->assertSee("Latest {$exam->name} Jobs");
    }

    public function test_exam_cards_say_exam_preparation_instead_of_zero_jobs(): void
    {
        $this->get(route('exams'))->assertOk()->assertDontSee('0 Open Jobs')->assertSee('Recruitment tests');
        $this->get(route('jobs'))->assertOk()->assertSee('href="' . route('exams') . '"', false)->assertDontSee('Exam Groups');
    }
}
