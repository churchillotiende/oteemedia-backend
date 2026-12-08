<?php

namespace Tests\Feature\Livewire\Proposals;

use App\Livewire\Proposals\ListProposalTemplates;
use App\Models\Proposals\ProposalTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ListProposalTemplatesTest extends TestCase
{
    use RefreshDatabase;

    public ?User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /** @test */
    public function renders_successfully()
    {
        Livewire::test(ListProposalTemplates::class)
            ->assertStatus(200);
    }

    public function test_can_list_records(): void
    {
        $count = fake()->numberBetween(5, 15);
        ProposalTemplate::factory($count)->create();

        Livewire::test(ListProposalTemplates::class)
            ->assertViewHas('records', function ($records) use ($count) {
                $this->assertEquals($count, $records->total());

                return true;
            });
    }

    public function test_can_search_records(): void
    {
        $this->markTestIncomplete();

        return;

        $count = fake()->numberBetween(5, 15);
        ProposalTemplate::factory($count)->create();

        $proposal = ProposalTemplate::query()
            ->inRandomOrder()
            ->first();

        Livewire::withQueryParams(['query' => substr($proposal, 0, -3)])
            ->test(ListProposalTemplates::class)
            ->assertViewHas('records', function ($records) use ($proposal) {
                $instance = $records->first(fn ($val, $key) => $val->name == $proposal->name);
                $this->assertModelExists($instance);

                return true;
            });
    }
}
