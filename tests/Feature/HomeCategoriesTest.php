<?php

namespace Tests\Feature;

use App\Http\Controllers\HomeController;
use App\Models\Category;
use Tests\TestCase;

/** The homepage shows the first 8 categories (core subjects first) and a "View more" button for the rest. */
class HomeCategoriesTest extends TestCase
{
    public function test_homepage_shows_eight_categories_and_a_view_more_button(): void
    {
        $all = Category::coreFirst(Category::withStats());
        $shown = $all->take(HomeController::HOME_CATEGORIES);
        $hidden = $all->slice(HomeController::HOME_CATEGORIES);
        $this->assertNotEmpty($hidden, 'Needs more than 8 categories to test the button');

        $response = $this->get('/')->assertOk();
        foreach ($shown as $category) {
            $response->assertSee('href="' . route('mcqs', $category->slug) . '" class="sc-card', false);
        }
        $response->assertDontSee('href="' . route('mcqs', $hidden->first()->slug) . '" class="sc-card', false)
            ->assertSee('View more categories (' . $hidden->count() . ' more)', false)
            ->assertSee('href="' . route('categories') . '"', false);
    }

    public function test_categories_page_lists_core_subjects_first(): void
    {
        $hrefs = collect(Category::coreFirst(Category::withStats()))
            ->map(fn ($c) => 'href="' . route('mcqs', $c->slug) . '" class="sc-card')->all();
        $this->get('/categories')->assertOk()->assertSeeInOrder($hrefs, false);
    }

    public function test_mcqs_page_lists_core_subjects_first(): void
    {
        $first = Category::coreFirst(Category::all())->first(fn ($c) => ! in_array($c->slug, Category::CORE, true));
        $hrefs = collect(Category::CORE)->filter(fn ($s) => Category::where('slug', $s)->exists())
            ->push($first->slug)->map(fn ($s) => 'href="' . route('mcqs', $s) . '"')->all();
        $this->get('/mcqs')->assertOk()->assertSeeInOrder($hrefs, false);
    }
}
