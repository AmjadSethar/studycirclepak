<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Support\TemplateCopies;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TemplateCopiesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_only_calculation_templates_get_a_key(): void
    {
        $this->assertSame(
            'a population has standard deviation #. what is the standard error of the mean for samples of size #?',
            TemplateCopies::key('A population has standard deviation 12. What is the standard error of the mean for samples of size 144?'),
        );
        $this->assertNull(TemplateCopies::key('Article 25 of the Constitution of Pakistan, 1973 deals with:'));
        $this->assertNull(TemplateCopies::key('Section 302 of the Pakistan Penal Code deals with:'));
        $this->assertNull(TemplateCopies::key('Find the next number in the series: 2, 4, 8, 16, 32, ?'));
        $this->assertNull(TemplateCopies::key('Find the odd one out: 3, 5, 7, 9'));
        $this->assertNull(TemplateCopies::key('Which of the following words is spelled correctly?'));
    }

    public function test_copies_are_noindex_and_left_out_of_the_sitemap_while_the_kept_ones_stay(): void
    {
        $copy = Question::approved()->where('is_template_copy', true)->orderBy('id')->firstOrFail();
        $key = TemplateCopies::key($copy->text);
        $group = Question::approved()->get(['id', 'text', 'is_template_copy'])->filter(fn ($q) => TemplateCopies::key($q->text) === $key);
        $this->assertGreaterThanOrEqual(TemplateCopies::MIN_GROUP, $group->count());
        $this->assertSame(TemplateCopies::KEEP, $group->where('is_template_copy', false)->count());
        $kept = Question::findOrFail($group->firstWhere('is_template_copy', false)->id);

        $this->get($copy->url())->assertOk()->assertSee('<meta name="robots" content="noindex, follow">', false);
        $this->get($kept->url())->assertOk()->assertDontSee('<meta name="robots" content="noindex', false);

        $part = 'questions-' . (intdiv(Question::approved()->where('is_template_copy', false)->where('id', '<', $kept->id)->count(), 5000) + 1);
        $this->get(route('sitemap.part', $part))->assertOk()->assertSee(e($kept->url()), false);
        $all = '';
        $files = (int) ceil(Question::approved()->where('is_template_copy', false)->count() / 5000);
        for ($i = 1; $i <= $files; $i++) {
            $all .= $this->get(route('sitemap.part', "questions-$i"))->getContent();
        }
        $this->assertStringNotContainsString(e($copy->url()) . '<', $all);
    }

    public function test_refresh_flags_the_same_questions_again(): void
    {
        $before = Question::where('is_template_copy', true)->orderBy('id')->pluck('id')->all();
        $this->assertSame(count($before), TemplateCopies::refresh());
        $this->assertSame($before, Question::where('is_template_copy', true)->orderBy('id')->pluck('id')->all());
    }
}
