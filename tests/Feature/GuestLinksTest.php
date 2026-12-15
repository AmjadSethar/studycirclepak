<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** Logged-in members are not offered Log In / Register, and the guest-only pages send them to the dashboard. */
class GuestLinksTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guests_see_log_in_and_register_links(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('href="' . route('login') . '"', false)
            ->assertSee('href="' . route('register') . '"', false);
    }

    public function test_members_see_no_log_in_or_register_links_and_are_redirected_from_those_pages(): void
    {
        $user = User::create(['name' => 'Member', 'email' => 'member' . uniqid() . '@example.test', 'password' => bcrypt(uniqid())])->fresh();

        foreach (['/', '/about', '/mcqs'] as $page) {
            $this->actingAs($user)->get($page)->assertOk()
                ->assertDontSee('href="' . route('login') . '"', false)
                ->assertDontSee('href="' . route('register') . '"', false);
        }
        $this->actingAs($user)->get('/')->assertSee('href="' . route('dashboard.profile') . '"', false);

        foreach (['/login', '/register', '/forgot-password'] as $page) {
            $this->actingAs($user)->get($page)->assertRedirect(route('dashboard'));
        }
    }
}
