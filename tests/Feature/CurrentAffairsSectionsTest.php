<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use Tests\TestCase;

class CurrentAffairsSectionsTest extends TestCase
{
    public function test_pakistan_and_world_sections_list_their_own_topics(): void
    {
        $category = Category::where('slug', 'current-affairs')->firstOrFail();
        $sections = Category::CURRENT_AFFAIRS_SECTIONS;

        foreach ($sections as $key => $section) {
            $page = $this->get("/current-affairs/$key")->assertOk()->assertSee($section['name'] . ' MCQs');
            foreach ($section['topics'] as $topic) {
                $page->assertSee($topic . ' MCQs');
            }
            $newest = Question::approved()->where('category_id', $category->id)->whereIn('subject', $section['topics'])->latest('id')->first();
            $page->assertSee($newest->text);
        }

        $this->get('/current-affairs/sports')->assertNotFound();
        $this->get('/')->assertSee(route('current-affairs', 'pakistan'))->assertSee(route('current-affairs', 'world'));
        $this->get('/sitemaps/pages.xml')->assertSee(route('current-affairs', 'world'));
    }

    public function test_every_current_affairs_topic_belongs_to_one_section(): void
    {
        $category = Category::where('slug', 'current-affairs')->firstOrFail();
        $grouped = collect(Category::CURRENT_AFFAIRS_SECTIONS)->flatMap(fn ($s) => $s['topics']);
        $this->assertSame($grouped->count(), $grouped->unique()->count(), 'A topic is in both sections.');

        $used = Question::approved()->where('category_id', $category->id)->distinct()->pluck('subject');
        $missing = $used->diff($grouped)->values()->all();
        $this->assertSame([], $missing, 'Current Affairs topics not in any section: ' . implode(', ', $missing));
    }
}
