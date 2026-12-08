<?php

namespace Tests\Feature\Livewire\Proposals;

use App\Livewire\Proposals\EditProposal;
use Livewire\Livewire;
use Tests\TestCase;

class EditProposalTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditProposal::class)
            ->assertStatus(200);
    }
}
