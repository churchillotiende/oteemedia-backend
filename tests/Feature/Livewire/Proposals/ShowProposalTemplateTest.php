<?php

namespace Tests\Feature\Livewire\Proposals;

use App\Livewire\Proposals\ShowProposalTemplate;
use Livewire\Livewire;
use Tests\TestCase;

class ShowProposalTemplateTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ShowProposalTemplate::class)
            ->assertStatus(200);
    }
}
