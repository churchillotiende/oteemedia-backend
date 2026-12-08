<?php

namespace Tests\Feature\Http\Controllers\Auth;

use App\Http\Controllers\Auth\AuthenticationController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationControllerTest extends TestCase
{
    use RefreshDatabase;

    public ?User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /**
     * A basic feature test example.
     */
    public function test_can_log_out(): void
    {
        $this->post(action([AuthenticationController::class, 'destroy']))
            ->assertRedirectToRoute('login');

        $this->assertFalse(\Auth::check());
    }
}
