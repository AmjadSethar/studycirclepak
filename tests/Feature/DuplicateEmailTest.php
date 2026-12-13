<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** One inbox, one account: exact, case, spacing and Gmail-alias duplicates are refused. */
class DuplicateEmailTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::current()->update(['allow_registration' => true]);
    }

    public function test_canonical_email_folds_gmail_aliases_only(): void
    {
        $this->assertSame('janedoe@gmail.com', User::canonicalEmail(' Jane.Doe+mcqs@GoogleMail.com '));
        $this->assertSame('janedoe@gmail.com', User::canonicalEmail('j.a.n.e.d.o.e@gmail.com'));
        $this->assertSame('jane.doe+x@example.com', User::canonicalEmail('Jane.Doe+x@Example.com'));
    }

    public function test_registration_refuses_an_address_that_already_has_an_account(): void
    {
        $local = 'dupcheck'.uniqid();
        User::create(['name' => 'Owner', 'email' => "$local.pk@gmail.com", 'password' => 'secret-pass-1']);
        User::create(['name' => 'Owner 2', 'email' => "$local@example.test", 'password' => 'secret-pass-1']);

        foreach (["$local.pk@gmail.com", strtoupper($local).'.PK@Gmail.com', " $local.pk@gmail.com ", "{$local}pk@gmail.com",
            "$local.pk+test@gmail.com", "{$local}pk@googlemail.com", "$local@example.test"] as $email) {
            auth()->logout();
            $this->post('/register', ['name' => 'Copy', 'email' => $email, 'password' => 'goodpass1'])
                ->assertSessionHasErrors(['email' => 'An account with that email already exists.']);
        }
        $this->assertSame(2, User::where('email', 'like', "$local%")->count());

        // A genuinely different address still registers.
        auth()->logout();
        $this->post('/register', ['name' => 'New', 'email' => "{$local}other@gmail.com", 'password' => 'goodpass1'])->assertSessionHasNoErrors();
    }

    public function test_profile_email_change_cannot_take_another_accounts_gmail_alias(): void
    {
        $local = 'dupprof'.uniqid();
        User::create(['name' => 'Owner', 'email' => "$local@gmail.com", 'password' => 'secret-pass-1']);
        $me = User::create(['name' => 'Me', 'email' => "$local.me@gmail.com", 'password' => 'secret-pass-1'])->fresh();

        $this->actingAs($me)->put('/dashboard/profile', ['name' => 'Me', 'email' => "{$local}+2@gmail.com", 'current_password' => 'secret-pass-1'])
            ->assertSessionHasErrors(['email' => 'That email is already in use.']);
        // Re-saving my own address is fine.
        $this->actingAs($me)->put('/dashboard/profile', ['name' => 'Me Again', 'email' => "$local.me@gmail.com"])->assertSessionHasNoErrors();
    }
}
