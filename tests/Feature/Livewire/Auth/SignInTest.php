<?php

namespace Tests\Feature\Livewire\Auth;

use App\Livewire\Auth\SignIn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SignInTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function renders_successfully()
    {
        Livewire::test(SignIn::class)
            ->assertStatus(200);
    }

    public function test_can_log_in(): void
    {
        $user = User::factory()->create();

        Livewire::test(SignIn::class)
            ->set('email', $user->email)
            ->set('password', 'password')
            ->call('submit')
            ->assertRedirect(route('account.profile'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_can_not_login_with_invalid_input(): void
    {
        Livewire::test(SignIn::class)
            ->call('submit')
            ->assertHasErrors(['password', 'email']);
    }

    public function test_can_not_login_with_invalid_credentials(): void
    {
        Livewire::test(SignIn::class)
            ->set('email', 'invalid-email')
            ->set('password', 'invalid-password')
            ->call('submit')
            ->assertHasErrors('email');
    }
}
