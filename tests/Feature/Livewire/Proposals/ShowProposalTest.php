<?php

namespace Tests\Feature\Livewire\Proposals;

use App\Livewire\Proposals\ShowProposal;
use Livewire\Livewire;
use Tests\TestCase;

class ShowProposalTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ShowProposal::class)
            ->assertStatus(200);
    }
}
