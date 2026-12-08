<?php

namespace Tests\Feature\Livewire\Proposals;

use App\Livewire\Proposals\ListProposals;
use Livewire\Livewire;
use Tests\TestCase;

class ListProposalsTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListProposals::class)
            ->assertStatus(200);
    }
}
