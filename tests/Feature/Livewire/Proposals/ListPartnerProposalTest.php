<?php

namespace Tests\Feature\Livewire\Proposals;

use App\Livewire\Proposals\ListPartnerProposal;
use Livewire\Livewire;
use Tests\TestCase;

class ListPartnerProposalTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListPartnerProposal::class)
            ->assertStatus(200);
    }
}
