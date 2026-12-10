<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_account_cannot_log_in_and_registration_is_absent(): void
    {
        User::factory()->create(['email' => 'inactive@example.test', 'password' => 'correct-password', 'is_active' => false]);
        $this->post(route('login.store'), ['email' => 'inactive@example.test', 'password' => 'correct-password'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->get('/register')->assertNotFound();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), ['email' => 'missing@example.test', 'password' => 'wrong-password']);
        }
        $response = $this->post(route('login.store'), ['email' => 'missing@example.test', 'password' => 'wrong-password'])->assertSessionHasErrors('email');
        $this->assertStringContainsString('Too many', $response->getSession()->get('errors')->first('email'));
    }
}
