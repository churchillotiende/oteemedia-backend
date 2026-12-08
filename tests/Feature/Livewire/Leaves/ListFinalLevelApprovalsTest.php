<?php

namespace Tests\Feature\Livewire\Leaves;

use App\Livewire\Employees\Leave\FinalLevelApproval;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire;
use Tests\TestCase;

class ListFinalLevelApprovalsTest extends TestCase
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
     * @test
     */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(FinalLevelApproval::class)
            ->assertStatus(200);
    }
}
