<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Subject;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SeoPagesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_topic_page_lists_its_questions_with_canonical_and_breadcrumbs(): void
    {
        $topic = Subject::whereHas('category', fn ($q) => $q->where('slug', 'english'))->where('slug', 'synonyms')->firstOrFail();
        $first = $topic->questions()->orderBy('id')->firstOrFail();

        $this->get('/mcqs/english/synonyms')
            ->assertOk()
            ->assertSee('<title>Synonyms MCQs with Answers (English) — StudyCirclePak</title>', false)
            ->assertSee('<link rel="canonical" href="' . route('mcqs.topic', ['english', 'synonyms']) . '">', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee($first->url(), false);

        $this->get('/mcqs/english/synonyms?page=2')->assertOk()
            ->assertSee('<link rel="canonical" href="' . route('mcqs.topic', ['english', 'synonyms']) . '?page=2">', false);
        $this->get('/mcqs/english/synonyms?page=999')->assertNotFound();
        $this->get('/mcqs/english/synonyms?page=2')->assertSee('<meta name="robots" content="noindex, follow">', false);
        $this->get('/mcqs/english/synonyms')->assertDontSee('noindex', false);
        $this->assertStringNotContainsString('?page=', $this->get('/sitemaps/topics.xml')->getContent());
        $this->get('/mcqs/english/not-a-topic')->assertNotFound();
    }

    public function test_old_subject_query_links_redirect_to_the_topic_url(): void
    {
        $this->get('/mcqs/english?subject=Synonyms')->assertRedirect(route('mcqs.topic', ['english', 'synonyms']))->assertStatus(301);
        // With other filters it stays a (noindex) filtered list.
        $this->get('/mcqs/english?subject=Synonyms&difficulty=Easy')->assertOk()->assertSee('<meta name="robots" content="noindex, follow">', false);
    }

    public function test_question_page_shows_answer_and_structured_data(): void
    {
        $question = Question::approved()->with('category')->orderBy('id')->firstOrFail();

        $this->get($question->url())
            ->assertOk()
            ->assertSee('<link rel="canonical" href="' . $question->url() . '">', false)
            ->assertSee('"@type":"Quiz"', false)
            ->assertSee('Correct answer:', false)
            ->assertSee(e($question->correctOptionText()), false);

        $this->get(route('mcqs.show', [$question->id, 'wrong-slug']))->assertStatus(301)->assertRedirect($question->url());
        $this->get('/mcq/' . $question->id)->assertStatus(301);
    }

    public function test_unapproved_questions_have_no_public_page(): void
    {
        $pending = Question::approved()->firstOrFail()->replicate();
        $pending->text = 'Pending question for SEO test?';
        $pending->status = 'Pending';
        $pending->save();

        $this->get($pending->url())->assertNotFound();
    }

    public function test_retired_duplicate_redirects_to_the_kept_question(): void
    {
        $kept = Question::approved()->with('category')->orderBy('id')->firstOrFail();
        $retired = $kept->replicate();
        $retired->status = 'Rejected';
        $retired->save();

        $this->get('/mcq/' . $retired->id . '/' . $kept->slug())->assertStatus(301)->assertRedirect($kept->url());
        $this->get('/mcq/999999999/no-such-question')->assertNotFound();
    }

    public function test_sitemaps_cover_pages_topics_and_every_indexable_question(): void
    {
        Cache::flush();
        $index = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();
        $indexable = Question::approved()->where('is_template_copy', false)->count();
        $files = (int) ceil($indexable / 5000);
        $this->assertSame($files + 2, substr_count($index, '<sitemap>'));

        $this->assertStringContainsString(route('mcqs', 'english'), $this->get('/sitemaps/pages.xml')->assertOk()->getContent());
        $this->assertStringContainsString(route('mcqs.topic', ['english', 'synonyms']), $this->get('/sitemaps/topics.xml')->assertOk()->getContent());

        $urls = 0;
        for ($i = 1; $i <= $files; $i++) {
            $urls += substr_count($this->get("/sitemaps/questions-$i.xml")->assertOk()->getContent(), '<url>');
        }
        $this->assertSame($indexable, $urls);
        $this->get('/sitemaps/questions-' . ($files + 1) . '.xml')->assertNotFound();
    }
}
