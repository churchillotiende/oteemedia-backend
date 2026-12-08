<?php

namespace Tests\Feature\Livewire\Knowledgebase\Appraisals;

use App\Livewire\Knowledgebase\EditStaffEvaluation;
use App\Models\Knowledgebase\Appraisal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire;
use Tests\TestCase;

class EditStaffEvaluationsTest extends TestCase
{
    use RefreshDatabase;

    public ?User $user;

    protected function setUp(): void
    {
        parent::setup();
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

        $appraisal = Appraisal::factory()->create();

        Livewire::test(EditStaffEvaluation::class, ['id' => $appraisal->id])
            ->assertStatus(200);
    }
}
