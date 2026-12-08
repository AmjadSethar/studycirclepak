<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use DatabaseTransactions;

    private function user(string $role): User
    {
        return User::create(['name' => "Contact $role", 'email' => 'contact-' . strtolower($role) . '-' . uniqid() . '@example.test',
            'password' => 'secret-pass-1', 'role' => $role])->fresh();
    }

    public function test_contact_form_is_saved_and_admin_can_manage_it(): void
    {
        Mail::fake();
        $subject = 'Test subject ' . uniqid();
        $this->post('/contact', ['name' => 'Ali', 'email' => 'ali@example.test', 'subject' => $subject, 'message' => "Hello\nThere"])
            ->assertRedirect();

        $message = ContactMessage::where('subject', $subject)->firstOrFail();
        $this->assertSame('New', $message->status);

        $admin = $this->user('Admin');
        $this->actingAs($admin)->get('/admin/messages')->assertOk()->assertSee($subject)->assertSee('ali@example.test');
        $this->actingAs($admin)->patch("/admin/messages/{$message->id}", ['status' => 'Replied'])->assertRedirect();
        $this->assertSame('Replied', $message->fresh()->status);
        $this->actingAs($admin)->get('/admin/messages?status=Replied')->assertSee($subject);
        $this->actingAs($admin)->delete("/admin/messages/{$message->id}")->assertRedirect();
        $this->assertNull($message->fresh());
    }

    public function test_messages_are_admin_only(): void
    {
        $this->get('/admin/messages')->assertRedirect();
        $this->actingAs($this->user('Moderator'))->get('/admin/messages')->assertForbidden();
    }
}
